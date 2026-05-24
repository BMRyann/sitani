<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Sitani Digital | Sistem Monitoring Pertanian Jagung</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Space Grotesk', 'sans-serif']
                    },
                    colors: {
                        primary: '#14532d',
                        secondary: '#22c55e',
                        dark: '#0f172a',
                        light: '#f8fafc'
                    },
                    boxShadow: {
                        glass: '0 8px 32px rgba(0,0,0,0.08)'
                    }
                }
            }
        }
    </script>

    <style>
        body {
            overflow-x: hidden;
        }

        .glass {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .gradient-text {
            background: linear-gradient(to right, #22c55e, #14532d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>

</head>

<body class="bg-slate-50 text-slate-800 font-sans">

    @php

        $totalPetani = \App\Models\User::where('role', 'petani')->count();

        $totalProduksi = \App\Models\Panen::sum('total_panen');

        $totalDinas = \App\Models\Panen::sum('hasil_dinas');

        $totalJual = \App\Models\Panen::sum('hasil_jual');

    @endphp

    <!-- Navbar -->
    <header class="fixed top-0 left-0 w-full z-50 bg-white/70 backdrop-blur-lg border-b border-slate-200">

        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <div class="flex items-center gap-2">

                <div
                    class="w-10 h-10 rounded-xl bg-green-700 flex items-center justify-center text-white font-bold">
                    S
                </div>

                <h1 class="text-2xl font-heading font-bold text-green-900">
                    Sitani Digital
                </h1>

            </div>

            <nav class="hidden lg:flex items-center gap-8 font-medium">

                <a href="#home" class="hover:text-green-700 transition">
                    Beranda
                </a>

                <a href="#tentang" class="hover:text-green-700 transition">
                    Tentang
                </a>

                <a href="#fitur" class="hover:text-green-700 transition">
                    Fitur
                </a>

                <a href="#kontak" class="hover:text-green-700 transition">
                    Kontak
                </a>

            </nav>

            <div class="flex items-center gap-3">

                <a href="/login"
                    class="hidden md:inline-flex px-5 py-2 rounded-xl border border-green-700 text-green-700 font-medium hover:bg-green-50 transition">
                    Login
                </a>

                <a href="/register"
                    class="px-5 py-2 rounded-xl bg-green-700 text-white font-medium hover:bg-green-800 transition">
                    Daftar
                </a>

            </div>

        </div>

    </header>

    <!-- Hero -->
    <section id="home" class="relative min-h-screen flex items-center overflow-hidden pt-28">

        <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=1600&auto=format&fit=crop"
            class="absolute inset-0 w-full h-full object-cover" />

        <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/40 to-black/20"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">

            <div class="text-white">

                <span
                    class="inline-flex px-5 py-2 rounded-full bg-green-500/20 border border-green-300/20 text-green-100 text-sm mb-6">
                    Sistem Monitoring Pertanian Jagung
                </span>

                <h1 class="text-5xl lg:text-7xl font-heading font-bold leading-tight mb-6">

                    Pertanian Jagung
                    <span class="gradient-text">
                        Modern & Digital
                    </span>

                </h1>

                <p class="text-lg text-slate-200 leading-relaxed mb-8 max-w-xl">

                    Sitani Digital merupakan sistem informasi berbasis web
                    yang membantu petani, admin, dan dinas pertanian
                    dalam mengelola hasil produksi jagung,
                    monitoring panen, penjualan hasil panen,
                    dan penyaluran ke dinas secara digital dan terintegrasi.

                </p>

                <div class="flex flex-wrap gap-4">

                    <a href="/register"
                        class="px-8 py-4 rounded-2xl bg-green-600 hover:bg-green-700 transition font-semibold shadow-xl">
                        Mulai Sekarang
                    </a>

                    <a href="#fitur"
                        class="px-8 py-4 rounded-2xl glass hover:bg-white/20 transition font-semibold">
                        Lihat Fitur
                    </a>

                </div>

            </div>

            <!-- Hero Card -->
            <div class="hidden lg:flex justify-center">

                <div class="glass rounded-3xl p-8 w-full max-w-md text-white shadow-glass">

                    <div class="flex justify-between items-start mb-8">

                        <div>

                            <p class="text-slate-300 text-sm">
                                Total Produksi
                            </p>

                            <h2 class="text-5xl font-bold mt-2">
                                {{ number_format($totalProduksi) }} Kg
                            </h2>

                        </div>

                        <div
                            class="w-16 h-16 rounded-2xl bg-green-500/20 flex items-center justify-center">

                            <span class="material-symbols-outlined text-4xl">
                                agriculture
                            </span>

                        </div>

                    </div>

                    <div class="space-y-5">

                        <div>

                            <div class="flex justify-between text-sm mb-2">

                                <span>Total Disalurkan Ke Dinas</span>

                                <span>{{ number_format($totalDinas) }} Kg</span>

                            </div>

                            <div class="w-full bg-white/20 rounded-full h-3">

                                <div class="bg-green-400 h-3 rounded-full w-[75%]"></div>

                            </div>

                        </div>

                        <div>

                            <div class="flex justify-between text-sm mb-2">

                                <span>Total Dijual Sendiri</span>

                                <span>{{ number_format($totalJual) }} Kg</span>

                            </div>

                            <div class="w-full bg-white/20 rounded-full h-3">

                                <div class="bg-yellow-400 h-3 rounded-full w-[85%]"></div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Tentang -->
    <section id="tentang" class="py-28 bg-white">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-16">

                <h2 class="text-4xl font-heading font-bold mb-4">
                    Tentang Sitani Digital
                </h2>

                <p class="text-slate-600 max-w-4xl mx-auto leading-relaxed">

                    Sitani Digital merupakan sistem informasi pertanian jagung
                    berbasis web yang membantu petani, admin, dan dinas pertanian
                    dalam mengelola data hasil panen, distribusi hasil produksi,
                    penjualan jagung, serta monitoring produksi secara digital,
                    cepat, dan terintegrasi.

                </p>

            </div>

            <div class="grid md:grid-cols-3 gap-8">

                <!-- Monitoring -->
                <div class="bg-slate-50 p-8 rounded-3xl hover:-translate-y-2 transition duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-green-100 text-green-700 flex items-center justify-center mb-6">

                        <span class="material-symbols-outlined text-4xl">
                            monitoring
                        </span>

                    </div>

                    <h3 class="text-2xl font-bold mb-4">
                        Monitoring Produksi
                    </h3>

                    <p class="text-slate-600 leading-relaxed">

                        Memantau data hasil panen petani secara real-time
                        berdasarkan total produksi, hasil penjualan,
                        dan penyaluran ke dinas.

                    </p>

                </div>

                <!-- Laporan -->
                <div class="bg-slate-50 p-8 rounded-3xl hover:-translate-y-2 transition duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-yellow-100 text-yellow-700 flex items-center justify-center mb-6">

                        <span class="material-symbols-outlined text-4xl">
                            analytics
                        </span>

                    </div>

                    <h3 class="text-2xl font-bold mb-4">
                        Laporan Otomatis
                    </h3>

                    <p class="text-slate-600 leading-relaxed">

                        Sistem menghasilkan laporan produksi dan persentase
                        distribusi secara otomatis berdasarkan data panen petani.

                    </p>

                </div>

                <!-- Multi Role -->
                <div class="bg-slate-50 p-8 rounded-3xl hover:-translate-y-2 transition duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-6">

                        <span class="material-symbols-outlined text-4xl">
                            groups
                        </span>

                    </div>

                    <h3 class="text-2xl font-bold mb-4">
                        Multi Role Access
                    </h3>

                    <p class="text-slate-600 leading-relaxed">

                        Hak akses berbeda untuk admin, petani,
                        dan dinas pertanian sehingga pengelolaan
                        data menjadi lebih aman dan terstruktur.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- Statistik -->
    <section class="py-24 bg-green-800 text-white">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-10 text-center">

                <div>

                    <h2 class="text-5xl font-bold mb-3">
                        {{ $totalPetani }}+
                    </h2>

                    <p>Petani Aktif</p>

                </div>

                <div>

                    <h2 class="text-5xl font-bold mb-3">
                        {{ number_format($totalProduksi) }}
                    </h2>

                    <p>Total Produksi (Kg)</p>

                </div>

                <div>

                    <h2 class="text-5xl font-bold mb-3">
                        {{ number_format($totalDinas) }}
                    </h2>

                    <p>Disalurkan ke Dinas</p>

                </div>

                <div>

                    <h2 class="text-5xl font-bold mb-3">
                        {{ number_format($totalJual) }}
                    </h2>

                    <p>Hasil Dijual</p>

                </div>

            </div>

        </div>

    </section>

    <!-- Fitur -->
    <section id="fitur" class="py-28 bg-slate-50">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-16">

                <h2 class="text-4xl font-heading font-bold mb-4">
                    Fitur Utama Sistem
                </h2>

                <p class="text-slate-600">
                    Fitur digital untuk pengelolaan produksi jagung modern.
                </p>

            </div>

            <div class="grid lg:grid-cols-3 gap-8">

                <!-- Input -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition">

                    <span class="material-symbols-outlined text-5xl text-green-700 mb-6">
                        agriculture
                    </span>

                    <h3 class="text-2xl font-bold mb-4">
                        Input Produksi
                    </h3>

                    <p class="text-slate-600">

                        Petani dapat menginput hasil panen jagung,
                        hasil penjualan, dan penyaluran ke dinas.

                    </p>

                </div>

                <!-- Monitoring -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition">

                    <span class="material-symbols-outlined text-5xl text-yellow-600 mb-6">
                        monitoring
                    </span>

                    <h3 class="text-2xl font-bold mb-4">
                        Monitoring Data
                    </h3>

                    <p class="text-slate-600">

                        Admin dan dinas dapat memantau seluruh
                        data produksi petani secara real-time.

                    </p>

                </div>

                <!-- Laporan -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition">

                    <span class="material-symbols-outlined text-5xl text-blue-700 mb-6">
                        assessment
                    </span>

                    <h3 class="text-2xl font-bold mb-4">
                        Laporan Otomatis
                    </h3>

                    <p class="text-slate-600">

                        Sistem menghasilkan laporan total produksi,
                        persentase distribusi dinas,
                        dan hasil penjualan otomatis.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="py-28">

        <div class="max-w-6xl mx-auto px-6">

            <div
                class="relative overflow-hidden rounded-[40px] bg-gradient-to-r from-green-800 to-green-600 p-14 text-center text-white">

                <h2 class="text-5xl font-heading font-bold mb-6">
                    Siap Bergabung?
                </h2>

                <p class="text-lg text-green-100 max-w-2xl mx-auto mb-10">

                    Mulai transformasi digital pertanian jagung Anda bersama
                    Sitani Digital sekarang juga.

                </p>

                <div class="flex flex-wrap justify-center gap-4">

                    <a href="/register"
                        class="px-8 py-4 rounded-2xl bg-white text-green-700 font-bold hover:scale-105 transition">
                        Daftar Sekarang
                    </a>

                    <a href="/login"
                        class="px-8 py-4 rounded-2xl border border-white/30 hover:bg-white/10 transition">
                        Login Sistem
                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer id="kontak" class="bg-slate-950 text-slate-300 py-16">

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-10">

            <div>

                <h2 class="text-3xl font-heading font-bold text-white mb-4">
                    Sitani Digital
                </h2>

                <p class="text-slate-400 leading-relaxed">

                    Platform digital monitoring pertanian jagung
                    berbasis data produksi dan distribusi hasil panen.

                </p>

            </div>

            <div>

                <h3 class="text-white font-semibold mb-4">
                    Menu
                </h3>

                <ul class="space-y-3">

                    <li>
                        <a href="#" class="hover:text-green-400 transition">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-green-400 transition">
                            Tentang
                        </a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-green-400 transition">
                            Fitur
                        </a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-green-400 transition">
                            Kontak
                        </a>
                    </li>

                </ul>

            </div>

            <div>

                <h3 class="text-white font-semibold mb-4">
                    Layanan
                </h3>

                <ul class="space-y-3">

                    <li>Input Produksi</li>
                    <li>Monitoring Produksi</li>
                    <li>Laporan Otomatis</li>
                    <li>Manajemen Penjualan</li>

                </ul>

            </div>

            <div>

                <h3 class="text-white font-semibold mb-4">
                    Kontak
                </h3>

                <ul class="space-y-3">

                    <li>support@sitani.id</li>
                    <li>+62 812 3456 7890</li>
                    <li>Indonesia</li>

                </ul>

            </div>

        </div>

        <div class="border-t border-slate-800 mt-12 pt-8 text-center text-slate-500">
            © 2026 Sitani Digital. All Rights Reserved.
        </div>

    </footer>

</body>

</html>