<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Portal Politeknik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-stone-200 p-8">
        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto mb-4 rounded-xl bg-red-900 text-white flex items-center justify-center text-xl font-bold">
                P
            </div>
            <h1 class="text-2xl font-bold text-stone-900">Portal Politeknik</h1>
            <p class="text-sm text-stone-500 mt-2">Silakan masuk ke akun administrator</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-stone-700 mb-2">
                    Email
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-red-900 focus:ring-red-900"
                    placeholder="Masukkan email"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-stone-700 mb-2">
                    Password
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-red-900 focus:ring-red-900"
                    placeholder="Masukkan password"
                >
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-stone-300">
                Ingat saya
            </label>

            <button
                type="submit"
                class="w-full rounded-lg bg-red-900 hover:bg-red-950 text-white font-semibold py-3 transition"
            >
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-stone-400 mt-8">
            &copy; {{ date('Y') }} Portal Institusi Politeknik
        </p>
    </div>

</body>
</html>