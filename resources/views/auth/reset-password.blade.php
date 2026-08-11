@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-md shadow-md">
    <h2 class="text-2xl font-semibold mb-4">Reset password</h2>

    @if ($errors->any())
        <div class="mb-4 text-sm text-red-600">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', request()->email) }}" required class="w-full border-gray-200 rounded-md p-2" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">New Password</label>
            <input type="password" name="password" required class="w-full border-gray-200 rounded-md p-2" />
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" required class="w-full border-gray-200 rounded-md p-2" />
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('login') }}" class="text-sm text-gray-500">Back to login</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Reset password</button>
        </div>
    </form>
</div>
@endsection
