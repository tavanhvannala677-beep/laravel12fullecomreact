<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class InventoryService
{
    public function reserveFromCartItems(array $cartItems): void
    {
        foreach ($cartItems as $cartItem) {
            $this->adjustInventoryForItem($cartItem, -1);
        }
    }

    public function releaseFromOrderItems($orderItems): void
    {
        foreach ($orderItems as $orderItem) {
            $this->adjustInventoryForOrderItem($orderItem, 1);
        }
    }

    private function adjustInventoryForItem(array $cartItem, int $direction): void
    {
        $product = Product::find($cartItem['product_id']);
        if (!$product) {
            return;
        }

        $quantity = (int) ($cartItem['quantity'] ?? 0);
        if ($quantity <= 0) {
            return;
        }

        $optionIds = Arr::get($cartItem, 'option_ids', []);
        if (!empty($optionIds)) {
            $variation = $this->findVariation($product->id, $optionIds);
            if ($variation) {
                $variation->quantity = max(0, (int) $variation->quantity + ($direction * $quantity));
                $variation->save();
                return;
            }
        }

        if ($product->quantity !== null) {
            $current = (int) $product->quantity;
            $product->quantity = max(0, $current + ($direction * $quantity));
            $product->save();
        } else {
            Log::info('Inventory not updated: product quantity is null', ['product_id' => $product->id]);
        }
    }

    private function adjustInventoryForOrderItem($orderItem, int $direction): void
    {
        $productId = $orderItem->product_id;
        $product = Product::find($productId);
        if (!$product) {
            return;
        }

        $quantity = (int) $orderItem->quantity;
        if ($quantity <= 0) {
            return;
        }

        $optionIds = $orderItem->variation_type_option_ids ?? [];
        if (!empty($optionIds)) {
            $variation = $this->findVariation($product->id, $optionIds);
            if ($variation) {
                $variation->quantity = max(0, (int) $variation->quantity + ($direction * $quantity));
                $variation->save();
                return;
            }
        }

        if ($product->quantity !== null) {
            $current = (int) $product->quantity;
            $product->quantity = max(0, $current + ($direction * $quantity));
            $product->save();
        }
    }

    private function findVariation(int $productId, array $optionIds): ?ProductVariation
    {
        $optionIds = array_values($optionIds);
        sort($optionIds);
        $optionIdsJson = json_encode($optionIds);

        return ProductVariation::where('product_id', $productId)
            ->where('variation_type_option_ids', $optionIdsJson)
            ->first();
    }
}
