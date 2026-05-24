<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | Sitani Digital</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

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

            {{-- Title --}}
            <h2 class="text-2xl font-bold text-center text-slate-800 mb-2">
                Lupa Password
            </h2>

            <p class="text-center text-slate-500 mb-6">
                Masukkan email kamu untuk menerima link reset password
            </p>

            {{-- Success Message --}}
            @if (session('success'))
                <div
                    class="mb-4 rounded-xl bg-green-100 border border-green-200 px-4 py-3 text-sm text-green-700">

                    {{ session('success') }}

                </div>
            @endif

            {{-- Error Message --}}
            @if ($errors->any())
                <div
                    class="mb-4 rounded-xl bg-red-100 border border-red-200 px-4 py-3 text-sm text-red-700">

                    {{ $errors->first() }}

                </div>
            @endif

            {{-- Form --}}
            <form
                method="POST"
                action="{{ route('password.email') }}"
                class="space-y-5">

                @csrf

                {{-- Email --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="Masukkan email kamu"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-green-600 focus:ring-2 focus:ring-green-200 focus:outline-none">

                </div>

                {{-- Button --}}
                <button
                    type="submit"
                    class="w-full rounded-xl bg-green-700 py-3 font-semibold text-white transition hover:bg-green-800">

                    Kirim Link Reset

                </button>

            </form>

            {{-- Back --}}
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

</body>

</html>