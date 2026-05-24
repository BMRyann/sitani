{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="id" class="light scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Sitani Digital</title>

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
                        secondary: '#22c55e',
                        dark: '#0f172a',
                        light: '#f8fafc'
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
                                transform: 'translateY(-12px)'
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
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .gradient-text {
            background: linear-gradient(to right, #4ade80, #166534);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .bg-pattern {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.08) 2%, transparent 0%),
                radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.06) 2%, transparent 0%);
            background-size: 60px 60px;
        }
    </style>
</head>

<body class="bg-slate-100">

    <main class="min-h-screen flex flex-col lg:flex-row">

        {{-- LEFT SIDE --}}
        <section
            class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-green-900 via-green-800 to-green-600 text-white">

            <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=1600&auto=format&fit=crop"
                class="absolute inset-0 w-full h-full object-cover opacity-25">

            <div class="absolute inset-0 bg-pattern"></div>

            <div class="relative z-10 flex flex-col justify-center px-16 py-20 animate-fade">

                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 w-fit mb-8">

                    <span class="material-symbols-outlined text-green-300 text-sm">
                        agriculture
                    </span>

                    <span class="text-sm text-green-100">
                        Smart Farming Platform
                    </span>

                </div>

                <h1 class="font-heading text-6xl font-bold leading-tight mb-6">
                    Bergabung Bersama
                    <span class="gradient-text">
                        Sitani Digital
                    </span>
                </h1>

                <p class="text-lg text-green-100 leading-relaxed max-w-xl mb-10">
                    Daftarkan akun Anda untuk mengakses sistem pertanian digital,
                    monitoring hasil panen, dan pengelolaan data pertanian jagung modern.
                </p>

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

        {{-- RIGHT SIDE --}}
        <section class="w-full lg:w-1/2 flex items-center justify-center px-6 py-10 bg-slate-100">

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
                        Buat Akun
                    </h1>

                    <p class="text-slate-500">
                        Registrasi akun Sitani Digital
                    </p>

                </div>

                {{-- Card --}}
                <div class="bg-white rounded-[32px] p-8 shadow-2xl shadow-slate-200 border border-slate-100">

                    @if ($errors->any())
                        <div class="mb-5 rounded-2xl bg-red-100 border border-red-200 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST" class="space-y-5">

                        @csrf

                        {{-- Nama --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text" name="nama" value="{{ old('nama') }}" required
                                placeholder="Masukkan nama lengkap"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 focus:border-green-600 focus:ring-green-600 transition">

                        </div>

                        {{-- Username --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Username
                            </label>

                            <input type="text" name="username" value="{{ old('username') }}" required
                                placeholder="Masukkan username"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 focus:border-green-600 focus:ring-green-600 transition">

                        </div>

                        {{-- Email --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Email
                            </label>

                            <input type="email" name="email" value="{{ old('email') }}" required
                                placeholder="Masukkan email"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 focus:border-green-600 focus:ring-green-600 transition">

                        </div>

                        {{-- No HP --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nomor HP
                            </label>

                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 focus:border-green-600 focus:ring-green-600 transition">

                        </div>

                        {{-- Alamat --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Alamat
                            </label>

                            <textarea name="alamat" rows="3" placeholder="Masukkan alamat"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 focus:border-green-600 focus:ring-green-600 transition">{{ old('alamat') }}</textarea>

                        </div>

                        {{-- Password --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Password
                            </label>

                            <div class="relative">

                                <input type="password" id="password" name="password" required
                                    placeholder="Masukkan password"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 pr-12 focus:border-green-600 focus:ring-green-600 transition">

                                <button type="button" onclick="togglePassword('password','eye1')"
                                    class="absolute right-4 top-1/2 -translate-y-1/2">

                                    <span class="material-symbols-outlined text-slate-500" id="eye1">
                                        visibility
                                    </span>

                                </button>

                            </div>

                        </div>

                        {{-- Konfirmasi Password --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Konfirmasi Password
                            </label>

                            <div class="relative">

                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                    placeholder="Konfirmasi password"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 pr-12 focus:border-green-600 focus:ring-green-600 transition">

                                <button type="button" onclick="togglePassword('password_confirmation','eye2')"
                                    class="absolute right-4 top-1/2 -translate-y-1/2">

                                    <span class="material-symbols-outlined text-slate-500" id="eye2">
                                        visibility
                                    </span>

                                </button>

                            </div>

                        </div>

                        {{-- Hidden Role --}}
                        <input type="hidden" name="role" value="petani">

                        {{-- Button --}}
                        <button type="submit"
                            class="w-full rounded-2xl bg-green-700 hover:bg-green-800 text-white py-4 font-semibold text-lg shadow-lg shadow-green-700/20 transition hover:scale-[1.02] active:scale-[0.98]">

                            Daftar Sekarang

                        </button>

                    </form>

                    {{-- Login --}}
                    <div class="mt-8 text-center">

                        <p class="text-slate-500 text-sm">
                            Sudah memiliki akun?

                            <a href="{{ route('login') }}" class="text-sm text-green-700 hover:underline">
                                Login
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
        function togglePassword(fieldId, iconId) {

            const field = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);

            if (field.type === 'password') {
                field.type = 'text';
                icon.innerHTML = 'visibility_off';
            } else {
                field.type = 'password';
                icon.innerHTML = 'visibility';
            }
        }
    </script>

</body>

</html>