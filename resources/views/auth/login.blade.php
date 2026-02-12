<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Education Center</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen flex items-center justify-center bg-slate-100">

<div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border border-gray-100">

    {{-- Header --}}
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Education Center System</h1>
        <p class="text-sm text-gray-500 mt-1">Secure Admin Login</p>
    </div>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
            <input type="email" name="email"
                value="{{ old('email') }}"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                placeholder="admin@example.com"
                required>
        </div>

        {{-- Password --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">Password</label>
            <input type="password" name="password"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                placeholder="••••••••"
                required>
        </div>

        {{-- Button --}}
        <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg font-semibold transition shadow-md">
            Login
        </button>
    </form>

    {{-- Footer --}}
    <div class="text-center mt-6 text-xs text-gray-400">
        © {{ date('Y') }} Education Center System
    </div>

</div>

</body>
</html>
