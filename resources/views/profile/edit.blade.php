@extends('layouts.store', ['title' => 'Edit Profile'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-[#0b1220]">Edit Profile</h1>
            <a href="{{ route('dashboard') }}" class="text-sm text-slate-600 hover:text-slate-900">Back</a>
        </div>

        <div class="mt-6 max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="post" action="{{ route('user.profile.update') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-sm text-slate-600">Name</label>
                    <input
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
                        required
                    >
                </div>
                <div>
                    <label class="text-sm text-slate-600">Phone</label>
                    <input
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
                    >
                </div>
                <div>
                    <label class="text-sm text-slate-600">Address</label>
                    <textarea
                        name="address"
                        rows="3"
                        class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
                    >{{ old('address', $user->address) }}</textarea>
                </div>

                <button class="rounded-full ecom-btn-primary px-6 py-2 text-sm font-semibold">Save</button>
            </form>
        </div>
    </div>
@endsection
