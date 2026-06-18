<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laundry Easy</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            font-family:'Poppins',sans-serif;
        }

        html{
            scroll-behavior:smooth;
        }

        .main-gradient{
            background:linear-gradient(
                135deg,
                #bfd4f5 0%,
                #efd4e0 100%
            );
        }

        .glass{
            background:rgba(255,255,255,.75);
            backdrop-filter:blur(15px);
        }

        .hero-overlay{
            background:
            linear-gradient(
                rgba(255,255,255,.15),
                rgba(255,255,255,.15)
            );
        }

        .hover-card{
            transition:.4s;
        }

        .hover-card:hover{
            transform:translateY(-10px);
        }
    </style>
</head>

<body class="bg-slate-50">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full z-50 glass border-b border-white/30">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-20">

            <!-- Logo -->
            <div class="flex items-center gap-3">

                <img
                    src="{{ asset('asset/img/logo.png') }}"
                    alt="Laundry Easy Logo"
                    class="w-14 h-14 object-contain">

                <div>

                    <h1 class="font-bold text-xl text-slate-800">
                        Laundry Easy
                    </h1>

                    <p class="text-xs text-slate-500">
                        Smart Laundry Management
                    </p>

                </div>

            </div>

            <!-- Menu -->
            <div class="hidden md:flex items-center gap-8">

                <a href="#dashboard"
                    class="font-medium text-slate-700 hover:text-blue-500 transition">
                    Dashboard
                </a>

                <a href="#fitur"
                    class="font-medium text-slate-700 hover:text-blue-500 transition">
                    Fitur
                </a>

                <a href="#tentang"
                    class="font-medium text-slate-700 hover:text-blue-500 transition">
                    Tentang
                </a>

                <a href="{{ route('login') }}"
                    class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-200 to-pink-200 shadow-lg hover:shadow-xl transition font-semibold">
                    Login
                </a>

            </div>

        </div>

    </div>

</nav>

<!-- HERO -->
<section id="dashboard" class="min-h-[90vh] flex items-center main-gradient relative overflow-hidden pt-24">

    <!-- Background Blur -->
    <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-200 rounded-full blur-3xl opacity-40"></div>
    <div class="absolute -bottom-24 -right-24 w-72 h-72 bg-pink-200 rounded-full blur-3xl opacity-40"></div>

    <div class="max-w-7xl mx-auto px-6 w-full relative">

        <div class="grid lg:grid-cols-2 gap-14 items-center">

            <!-- LEFT -->
            <div>

               
                <h1 class="text-5xl lg:text-6xl font-extrabold text-slate-800 leading-tight">

                    Kelola Laundry
                    <br>
                    Lebih Mudah,
                    <br>
                    Cepat &
                    Rapi

                </h1>

                <p class="mt-6 text-lg leading-8 text-slate-600 max-w-xl">

                    Kelola transaksi, pelanggan, pembayaran,
                    dan laporan usaha laundry dengan mudah.

                </p>

                <div class="mt-8 flex flex-wrap gap-4">

                    <a href="{{ route('login') }}"
                        class="px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-200 to-pink-200 font-semibold shadow-lg hover:shadow-xl hover:-translate-y-1 transition">

                        Mulai Sekarang

                    </a>

                    <a href="#fitur"
                        class="px-8 py-4 rounded-2xl bg-white border border-slate-200 shadow hover:bg-slate-100 transition">

                        Lihat Fitur

                    </a>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="flex justify-center">

                <div class="bg-white rounded-[32px] shadow-2xl p-4 border border-white">

                    <img
                        src="{{ asset('asset/img/dashboard.jpeg') }}"
                        alt="Dashboard Laundry Easy"
                        class="hero-img w-full max-w-[520px] rounded-2xl">

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FITUR -->
<section id="fitur" class="py-24 bg-slate-50">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Heading -->
<div class="text-center mb-8">

    <span class="inline-block px-6 py-2 rounded-full bg-blue-100 text-blue-600 font-semibold">
        ✨ Fitur Unggulan
    </span>

</div>

        <!-- CARD -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- CARD 1 -->
            <div class="bg-white rounded-3xl shadow-lg hover-card overflow-hidden">

                <img
                    src="{{ asset('asset/img/transaksi.jpeg') }}"
                    class="w-full h-56 object-cover">

                <div class="p-7">

                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl mb-5">
                        🧺
                    </div>

                    <h3 class="text-2xl font-bold text-slate-800">
                        Transaksi Cepat
                    </h3>

                    <p class="mt-3 text-slate-500 leading-7">
                        Input transaksi laundry hanya dalam hitungan detik
                        dengan proses yang cepat dan akurat.
                    </p>

                </div>

            </div>

            <!-- CARD 2 -->
            <div class="bg-white rounded-3xl shadow-lg hover-card overflow-hidden">

                <img
                    src="{{ asset('asset/img/customer.jpeg') }}"
                    class="w-full h-56 object-cover">

                <div class="p-7">

                    <div class="w-14 h-14 rounded-2xl bg-pink-100 flex items-center justify-center text-2xl mb-5">
                        👥
                    </div>

                    <h3 class="text-2xl font-bold text-slate-800">
                        Data Pelanggan
                    </h3>

                    <p class="mt-3 text-slate-500 leading-7">
                        Seluruh data pelanggan tersimpan otomatis beserta
                        riwayat transaksi dan pembayaran.
                    </p>

                </div>

            </div>

            <!-- CARD 3 -->
            <div class="bg-white rounded-3xl shadow-lg hover-card overflow-hidden">

                <img
                    src="{{ asset('asset/img/paket.jpeg') }}"
                    class="w-full h-56 object-cover">

                <div class="p-7">

                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-2xl mb-5">
                        📦
                    </div>

                    <h3 class="text-2xl font-bold text-slate-800">
                        Paket Laundry 
                    </h3>

                    <p class="mt-3 text-slate-500 leading-7">
                        Kelola berbagai jenis paket laundry beserta harga dan layanan sesuai kebutuhan pelanggan.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ABOUT -->
<section id="tentang" class="scroll-mt-24 py-16 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-14 items-start">

            <!-- IMAGE -->
            <div class="relative">

                <img
                    src="{{ asset('asset/img/laundry.jpeg') }}"
                    alt="Laundry Easy"
                    class="rounded-[30px] shadow-xl w-full">

                <!-- Floating Card -->
                <div class="absolute bottom-6 right-6 glass rounded-2xl px-6 py-4 shadow-lg">

                    <h3 class="text-3xl font-bold text-blue-600">
                        5+
                    </h3>

                    <p class="text-sm text-slate-500">
                        Tahun Pengalaman
                    </p>

                </div>

            </div>

            <!-- CONTENT -->
            <div>

                <span class="inline-block px-5 py-2 rounded-full bg-pink-100 text-pink-600 font-semibold mb-5">
                    Tentang Kami
                </span>

                <h2 class="text-5xl font-bold text-slate-800 leading-tight">

                    Digitalisasi Bisnis
                    Laundry Menjadi
                    Lebih Modern

                </h2>

                <p class="mt-5 text-lg leading-8 text-slate-500">

                    Laundry Easy merupakan solusi digital yang membantu
                    pemilik usaha laundry mengelola pelanggan,
                    transaksi, paket laundry, dan proses pencucian
                    secara lebih cepat, rapi, dan efisien dalam
                    satu dashboard.

                </p>

                <!-- STATISTIK -->
                <div class="grid grid-cols-2 gap-5 mt-8">

                    <div class="glass rounded-2xl p-5">

                        <h3 class="text-3xl font-bold text-blue-500">
                            1000+
                        </h3>

                        <p class="mt-1 text-slate-500">
                            Order Diproses
                        </p>

                    </div>

                    <div class="glass rounded-2xl p-5">

                        <h3 class="text-3xl font-bold text-pink-500">
                            500+
                        </h3>

                        <p class="mt-1 text-slate-500">
                            Pelanggan
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<footer class="bg-[#C6D5F3] border-t border-[#B5C8EE] mt-20">

    <div class="max-w-7xl mx-auto px-6 py-16">

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12">

            <!-- LOGO -->
            <div>

                <div class="flex items-center gap-3">

                    <img
                        src="{{ asset('asset/img/logo.png') }}"
                        class="w-16 h-16 rounded-full bg-white p-1 shadow">

                    <div>

                        <h2 class="font-bold text-2xl text-slate-800">
                            Laundry Easy
                        </h2>

                        <p class="text-slate-600 text-sm">
                            Smart Laundry Management
                        </p>

                    </div>

                </div>

                <!-- Social -->
                <div class="flex gap-3 mt-8">

                    <a href="#" class="w-11 h-11 rounded-xl bg-white shadow hover:bg-blue-500 hover:text-white transition flex items-center justify-center">
                        <i class="fab fa-instagram"></i>
                    </a>

                    <a href="#" class="w-11 h-11 rounded-xl bg-white shadow hover:bg-blue-500 hover:text-white transition flex items-center justify-center">
                        <i class="fab fa-facebook-f"></i>
                    </a>

                    <a href="#" class="w-11 h-11 rounded-xl bg-white shadow hover:bg-blue-500 hover:text-white transition flex items-center justify-center">
                        <i class="fab fa-x-twitter"></i>
                    </a>

                    <a href="#" class="w-11 h-11 rounded-xl bg-white shadow hover:bg-blue-500 hover:text-white transition flex items-center justify-center">
                        <i class="fab fa-youtube"></i>
                    </a>

                </div>

            </div>

            <!-- Alamat -->
            <div>

                <h3 class="text-xl font-bold text-slate-800">
                    Alamat
                </h3>

                <div class="w-14 h-1 bg-blue-500 rounded mt-2 mb-5"></div>

                <p class="text-slate-600 leading-8">

                    Jl. Contoh No.123<br>
                    Kota Anda<br>
                    Indonesia

                </p>

            </div>

            <!-- KONTAK -->
<div>

    <h3 class="text-xl font-bold text-slate-800">
        Kontak
    </h3>

    <div class="w-14 h-1 bg-blue-500 rounded mt-2 mb-6"></div>

    <div class="space-y-4 text-slate-700">

        <p>
            0812-3456-7890
        </p>

        <p>
            0812-3456-7890
        </p>

        <p class="break-all">
            laundryeasy@gmail.com
        </p>

    </div>

</div>
            <!-- Fitur -->
            <div>

                <h3 class="text-xl font-bold text-slate-800">
                    Fitur
                </h3>

                <div class="w-14 h-1 bg-blue-500 rounded mt-2 mb-5"></div>

                <ul class="space-y-3 text-slate-600">

                    <li>🧺 Transaksi Laundry</li>

                    <li>👥 Data Pelanggan</li>

                    <li>📦 Paket Laundry</li>

                    <li>👤 Manajemen Pengguna</li>

                </ul>

            </div>

        </div>

        <div class="border-t border-[#AEC5F0] mt-12 pt-6 text-center text-slate-600">

            © {{ date('Y') }} Laundry Easy. All Rights Reserved.

        </div>

    </div>

</footer>

</body>
</html>