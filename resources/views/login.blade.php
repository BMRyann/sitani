{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sitani Digital</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>

    {{-- Font --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    {{-- Icon --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['Space Grotesk', 'sans-serif'],
                        body: ['Inter', 'sans-serif']
                    },

                    colors: {
                        primary: '#166534',
                        secondary: '#22c55e'
                    },

                    animation: {
                        float: 'float 5s ease-in-out infinite',
                        fade: 'fade 1s ease-in-out',
                        slide: 'slide 0.8s ease'
                    },

                    keyframes: {
                        float: {
                            '0%,100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            }
                        },

                        fade: {
                            '0%': {
                                opacity: '0'
                            },
                            '100%': {
                                opacity: '1'
                            }
                        },

                        slide: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateX(40px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateX(0px)'
                            }
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .glass {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .gradient-text {
            background: linear-gradient(to right, #4ade80, #166534);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .bg-pattern {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(255, 255, 255, .07) 2%, transparent 0%),
                radial-gradient(circle at 75% 75%, rgba(255, 255, 255, .05) 2%, transparent 0%);
            background-size: 60px 60px;
        }
    </style>
</head>

<body class="bg-slate-100">

    <main class="min-h-screen flex flex-col lg:flex-row">

        {{-- LEFT --}}
        <section
            class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-green-950 via-green-800 to-green-600 text-white">

            {{-- Background --}}
            <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=1600&auto=format&fit=crop"
                class="absolute inset-0 w-full h-full object-cover opacity-20">

            <div class="absolute inset-0 bg-pattern"></div>

            <div class="relative z-10 flex flex-col justify-center px-16 py-20 animate-fade">

                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 w-fit mb-8">

                    <span class="material-symbols-outlined text-green-300 text-sm">
                        agriculture
                    </span>

                    <span class="text-sm text-green-100">
                        Platform Smart Farming Indonesia
                    </span>

                </div>

                <h1 class="font-heading text-6xl font-bold leading-tight mb-6">
                    Kelola Pertanian Jagung
                    <span class="gradient-text">
                        Lebih Modern
                    </span>
                </h1>

                <p class="text-lg text-green-100 leading-relaxed max-w-xl mb-10">
                    Sistem digital pertanian jagung untuk monitoring lahan,
                    prediksi panen, manajemen data petani,
                    dan laporan hasil pertanian secara real-time.
                </p>

                {{-- Statistik --}}
                <div class="grid grid-cols-3 gap-6">

                    <div class="glass rounded-2xl p-5 animate-float">
                        <h2 class="text-3xl font-bold">24/7</h2>
                        <p class="text-sm text-green-100 mt-2">
                            Monitoring
                        </p>
                    </div>

                    <div class="glass rounded-2xl p-5 animate-float" style="animation-delay: .5s">
    <h2 class="text-3xl font-bold">
        {{ \App\Models\User::where('role', 'petani')->count() }}+
    </h2>

    <p class="text-sm text-green-100 mt-2">
        Petani Terdaftar
    </p>
</div>

                    <div class="glass rounded-2xl p-5 animate-float" style="animation-delay: 1s">
                        <h2 class="text-3xl font-bold">100%</h2>
                        <p class="text-sm text-green-100 mt-2">
                            Digital
                        </p>
                    </div>

                </div>

            </div>

        </section>

        {{-- RIGHT --}}
        <section class="w-full lg:w-1/2 flex items-center justify-center px-6 py-10">

            <div class="w-full max-w-md animate-slide">

                {{-- Logo --}}
                <div class="text-center mb-8">

                <a href="/"
    class="w-20 h-20 mx-auto rounded-3xl bg-green-700 flex items-center justify-center shadow-xl shadow-green-900/20 mb-5 hover:scale-105 transition duration-300">

    <span class="text-white text-4xl font-bold font-heading">
        S
    </span>

</a>

                    <h1 class="text-4xl font-heading font-bold text-slate-800 mb-2">
                        Sitani Digital
                    </h1>

                    <p class="text-slate-500">
                        Login ke dashboard pertanian
                    </p>

                </div>

                {{-- Card --}}
                <div
                    class="bg-white rounded-[32px] p-8 shadow-2xl shadow-slate-200 border border-slate-100">

                    {{-- Success --}}
                    @if (session('success'))
                        <div
                            class="mb-5 rounded-2xl bg-green-100 border border-green-200 px-4 py-3 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error --}}
                    @if ($errors->any())
                        <div
                            class="mb-5 rounded-2xl bg-red-100 border border-red-200 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST"
                        class="space-y-6">

                        @csrf

                        {{-- Email / Username --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Email atau Username
                            </label>

                            <div class="relative">

                                <span
                                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    person
                                </span>

                                <input
                                    type="text"
                                    name="login"
                                    value="{{ old('login') }}"
                                    required
                                    autofocus
                                    placeholder="Masukkan email atau username"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 pl-12 pr-4 py-4 focus:border-green-600 focus:ring-green-600">

                            </div>

                        </div>

                        {{-- Password --}}
                        <div>

                            <div class="flex items-center justify-between mb-2">

                                <label class="text-sm font-semibold text-slate-700">
                                    Password
                                </label>

                            </div>

                            <div class="relative">

                                <span
                                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    lock
                                </span>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    required
                                    placeholder="Masukkan password"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 pl-12 pr-12 py-4 focus:border-green-600 focus:ring-green-600">

                                <button
                                    type="button"
                                    onclick="togglePassword()"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-green-700">

                                    <span class="material-symbols-outlined" id="eyeIcon">
                                        visibility
                                    </span>

                                </button>

                            </div>

                        </div>

                        {{-- Remember --}}
                        <div class="flex items-center">

                            <label class="flex items-center gap-3">

                                <input
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-slate-300 text-green-700 focus:ring-green-600">

                                <span class="text-sm text-slate-600">
                                    Ingat saya
                                </span>

                            </label>
                            

                        </div>

                        {{-- Button --}}
                        <button
                            type="submit"
                            class="w-full rounded-2xl bg-green-700 hover:bg-green-800 text-white py-4 font-semibold text-lg shadow-lg shadow-green-700/20 transition hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2">

                            Masuk

                            <span class="material-symbols-outlined">
                                arrow_forward
                            </span>

                        </button>
                        <div class="text-center mt-4">
    <a href="{{ route('password.request') }}"
        class="text-sm text-green-700 hover:underline">
        Lupa Password?
    </a>
</div>

                    </form>

                    {{-- Register --}}
                    <div class="mt-8 text-center">

                        <p class="text-slate-500 text-sm">

                            Belum memiliki akun?

                            <a href="{{ route('register') }}"
                                class="text-green-700 font-semibold hover:underline">

                                Daftar Sekarang

                            </a>

                        </p>

                    </div>

                </div>

                {{-- Footer --}}
                <div class="mt-8 text-center text-sm text-slate-400">

                    © {{ date('Y') }} Sitani Digital —
                    Smart Farming Jagung Indonesia

                </div>

            </div>

        </section>

    </main>

    {{-- Toggle Password --}}
    <script>
        function togglePassword() {

            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {

                password.type = 'text';
                eyeIcon.innerHTML = 'visibility_off';

            } else {

                password.type = 'password';
                eyeIcon.innerHTML = 'visibility';

            }
        }
    </script>

</body>

</html>