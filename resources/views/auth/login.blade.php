@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-md shadow-md">
    <h2 class="text-2xl font-semibold mb-4">Sign in to your account</h2>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-600">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 text-sm text-red-600">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border-gray-200 rounded-md p-2" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required class="w-full border-gray-200 rounded-md p-2" />
        </div>

        <div class="flex items-center justify-between mb-4">
            <label class="flex items-center text-sm">
                <input type="checkbox" name="remember" class="mr-2"> Remember me
            </label>
            <a href="{{ route('password.request') }}" class="text-sm text-blue-600">Forgot your password?</a>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('register') }}" class="text-sm text-gray-500">Create account</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Login</button>
        </div>
    </form>
</div>
@endsection
