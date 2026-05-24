<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Sitani Digital</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Icon --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md">

        {{-- Card --}}
        <div class="bg-white shadow-xl rounded-2xl p-8">

            {{-- Header --}}
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-slate-800">
                    Reset Password
                </h1>

                <p class="text-slate-500 mt-2 text-sm">
                    Masukkan password baru untuk akun kamu
                </p>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-4 rounded-xl bg-green-100 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-100 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">

                @csrf

                {{-- Token --}}
                <input type="hidden" name="token" value="{{ $token }}">

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $email ?? request()->email) }}"
                        readonly
                        required
                        class="w-full rounded-xl border border-slate-300 bg-slate-100 px-4 py-3 text-slate-600 focus:outline-none">
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                        Password Baru
                    </label>

                    <div class="relative">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Masukkan password baru"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-12 focus:border-green-600 focus:ring-2 focus:ring-green-200 focus:outline-none">

                        <button
                            type="button"
                            onclick="togglePassword('password', 'eye1')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500">

                            <span class="material-symbols-outlined" id="eye1">
                                visibility
                            </span>

                        </button>

                    </div>
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                        Konfirmasi Password
                    </label>

                    <div class="relative">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password baru"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-12 focus:border-green-600 focus:ring-2 focus:ring-green-200 focus:outline-none">

                        <button
                            type="button"
                            onclick="togglePassword('password_confirmation', 'eye2')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500">

                            <span class="material-symbols-outlined" id="eye2">
                                visibility
                            </span>

                        </button>

                    </div>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full rounded-xl bg-green-700 py-3 font-semibold text-white transition hover:bg-green-800">

                    Reset Password

                </button>

            </form>

            {{-- Login --}}
            <div class="mt-5 text-center text-sm text-slate-500">

                <a
                    href="{{ route('login') }}"
                    class="font-medium text-green-700 hover:underline">

                    Kembali ke Login

                </a>

            </div>

        </div>

        {{-- Footer --}}
        <p class="mt-5 text-center text-xs text-slate-400">
            © {{ date('Y') }} Sitani Digital
        </p>

    </div>

    {{-- Toggle Password --}}
    <script>
        function togglePassword(fieldId, iconId) {

            const input = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {

                input.type = 'text';
                icon.textContent = 'visibility_off';

            } else {

                input.type = 'password';
                icon.textContent = 'visibility';

            }
        }
    </script>

</body>

</html>