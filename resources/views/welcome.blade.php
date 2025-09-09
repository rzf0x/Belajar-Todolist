<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskMaster - Aplikasi Todo List Terbaik untuk Produktivitas Anda</title>
    <meta name="description"
        content="Tingkatkan produktivitas Anda dengan TaskMaster - aplikasi todo list yang mudah digunakan, powerful, dan dapat diandalkan untuk mengelola tugas harian Anda.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: '#ffffff',
                        foreground: '#374151',
                        card: '#fefce8',
                        'card-foreground': '#374151',
                        primary: '#d97706',
                        'primary-foreground': '#ffffff',
                        secondary: '#fefce8',
                        'secondary-foreground': '#374151',
                        muted: '#f8fafc',
                        'muted-foreground': '#374151',
                        accent: '#6366f1',
                        'accent-foreground': '#ffffff',
                        border: '#e5e7eb'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-background text-foreground font-sans">
    <!-- Header -->
    <header class="bg-background border-b border-border sticky top-0 z-50 backdrop-blur-sm bg-background/95">
        <nav class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary-foreground" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-foreground">TaskMaster</span>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="#features" class="text-foreground hover:text-primary transition-colors">Fitur</a>
                <a href="#demo" class="text-foreground hover:text-primary transition-colors">Demo</a>
                <a href="#pricing" class="text-foreground hover:text-primary transition-colors">Harga</a>
                <a href="#about" class="text-foreground hover:text-primary transition-colors">Tentang</a>
            </div>

            <div class="flex items-center space-x-4">
                <a href="{{ route('auth.login') }}">
                    <button class="hidden md:block text-foreground hover:text-primary transition-colors">Masuk</button>
                </a>
                <button
                    class="bg-primary text-primary-foreground px-6 py-2 rounded-lg hover:bg-primary/90 transition-colors font-medium">
                    Coba Gratis
                </button>
            </div>

            <!-- Mobile menu button -->
            <button class="md:hidden p-2" onclick="toggleMobileMenu()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </nav>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-background border-t border-border">
            <div class="px-4 py-4 space-y-4">
                <a href="#features" class="block text-foreground hover:text-primary transition-colors">Fitur</a>
                <a href="#demo" class="block text-foreground hover:text-primary transition-colors">Demo</a>
                <a href="#pricing" class="block text-foreground hover:text-primary transition-colors">Harga</a>
                <a href="#about" class="block text-foreground hover:text-primary transition-colors">Tentang</a>
                <button
                    class="block w-full text-left text-foreground hover:text-primary transition-colors">Masuk</button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-background py-20 lg:py-32">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold text-foreground mb-6 text-balance">
                Tingkatkan Produktivitas Anda dengan
                <span class="text-primary">TaskMaster</span>
            </h1>
            <p class="text-xl md:text-2xl text-muted-foreground mb-8 max-w-3xl mx-auto text-pretty">
                Kelola tugas, atur prioritas, dan capai tujuan Anda dengan aplikasi todo list yang powerful dan mudah
                digunakan
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button
                    class="bg-primary text-primary-foreground px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary/90 transition-colors shadow-lg">
                    Mulai Gratis Sekarang
                </button>
                <button
                    class="border border-border text-foreground px-8 py-4 rounded-lg text-lg font-medium hover:bg-muted transition-colors">
                    Lihat Demo
                </button>
            </div>
            <p class="text-sm text-muted-foreground mt-4">Gratis 14 hari • Tidak perlu kartu kredit</p>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="bg-secondary py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-4">Fitur Unggulan</h2>
                <p class="text-xl text-muted-foreground max-w-2xl mx-auto">
                    Semua yang Anda butuhkan untuk mengelola tugas dan meningkatkan produktivitas
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="bg-background p-8 rounded-xl shadow-sm border border-border hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-foreground mb-3">Manajemen Tugas Cerdas</h3>
                    <p class="text-muted-foreground">Buat, edit, dan kelola tugas dengan mudah. Atur prioritas dan
                        deadline untuk setiap tugas.</p>
                </div>

                <div
                    class="bg-background p-8 rounded-xl shadow-sm border border-border hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-accent/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-5 5v-5zM9 7H4l5-5v5zm6 10V7a1 1 0 00-1-1H5a1 1 0 00-1 1v10a1 1 0 001 1h9a1 1 0 001-1z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-foreground mb-3">Sinkronisasi Multi-Device</h3>
                    <p class="text-muted-foreground">Akses tugas Anda dari mana saja. Sinkronisasi otomatis di semua
                        perangkat Anda.</p>
                </div>

                <div
                    class="bg-background p-8 rounded-xl shadow-sm border border-border hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-foreground mb-3">Pengingat Pintar</h3>
                    <p class="text-muted-foreground">Dapatkan notifikasi tepat waktu untuk tugas penting. Jangan pernah
                        melewatkan deadline lagi.</p>
                </div>

                <div
                    class="bg-background p-8 rounded-xl shadow-sm border border-border hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-accent/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-foreground mb-3">Kolaborasi Tim</h3>
                    <p class="text-muted-foreground">Bagikan proyek dengan tim Anda. Bekerja sama secara real-time
                        untuk mencapai tujuan bersama.</p>
                </div>

                <div
                    class="bg-background p-8 rounded-xl shadow-sm border border-border hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-foreground mb-3">Analitik Produktivitas</h3>
                    <p class="text-muted-foreground">Pantau progress Anda dengan laporan dan statistik yang detail.
                        Tingkatkan efisiensi kerja Anda.</p>
                </div>

                <div
                    class="bg-background p-8 rounded-xl shadow-sm border border-border hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-accent/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-foreground mb-3">Keamanan Terjamin</h3>
                    <p class="text-muted-foreground">Data Anda aman dengan enkripsi end-to-end. Backup otomatis untuk
                        melindungi informasi penting.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Demo Section -->
    <section id="demo" class="bg-background py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-4">Lihat TaskMaster Beraksi</h2>
                <p class="text-xl text-muted-foreground max-w-2xl mx-auto">
                    Rasakan pengalaman menggunakan TaskMaster dengan demo interaktif kami
                </p>
            </div>

            <div class="max-w-4xl mx-auto">
                <div class="bg-card border border-border rounded-xl p-8 shadow-lg">
                    <div class="bg-background rounded-lg border border-border overflow-hidden">
                        <!-- Demo Header -->
                        <div class="bg-muted px-6 py-4 border-b border-border flex items-center justify-between">
                            <h3 class="font-semibold text-foreground">Proyek Saya</h3>
                            <button
                                class="bg-primary text-primary-foreground px-4 py-2 rounded-md text-sm font-medium">
                                + Tambah Tugas
                            </button>
                        </div>

                        <!-- Demo Content -->
                        <div class="p-6 space-y-4">
                            <div class="flex items-center space-x-3 p-3 bg-muted/50 rounded-lg">
                                <input type="checkbox" class="w-5 h-5 text-primary rounded" checked>
                                <span class="flex-1 line-through text-muted-foreground">Selesaikan presentasi
                                    klien</span>
                                <span class="text-sm text-primary bg-primary/10 px-2 py-1 rounded">Selesai</span>
                            </div>

                            <div class="flex items-center space-x-3 p-3 bg-background border border-border rounded-lg">
                                <input type="checkbox" class="w-5 h-5 text-primary rounded">
                                <span class="flex-1 text-foreground">Review proposal marketing</span>
                                <span class="text-sm text-accent bg-accent/10 px-2 py-1 rounded">Tinggi</span>
                            </div>

                            <div class="flex items-center space-x-3 p-3 bg-background border border-border rounded-lg">
                                <input type="checkbox" class="w-5 h-5 text-primary rounded">
                                <span class="flex-1 text-foreground">Meeting dengan tim development</span>
                                <span class="text-sm text-muted-foreground bg-muted px-2 py-1 rounded">Sedang</span>
                            </div>

                            <div class="flex items-center space-x-3 p-3 bg-background border border-border rounded-lg">
                                <input type="checkbox" class="w-5 h-5 text-primary rounded">
                                <span class="flex-1 text-foreground">Update dokumentasi API</span>
                                <span class="text-sm text-muted-foreground bg-muted px-2 py-1 rounded">Rendah</span>
                            </div>
                        </div>

                        <!-- Demo Stats -->
                        <div class="bg-muted px-6 py-4 border-t border-border">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-muted-foreground">Progress hari ini</span>
                                <span class="text-foreground font-medium">1 dari 4 tugas selesai</span>
                            </div>
                            <div class="mt-2 bg-background rounded-full h-2">
                                <div class="bg-primary h-2 rounded-full" style="width: 25%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-8">
                    <button
                        class="bg-primary text-primary-foreground px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary/90 transition-colors shadow-lg">
                        Coba Demo Lengkap
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section id="about" class="bg-secondary py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-4">Cerita Kami</h2>
                    <p class="text-xl text-muted-foreground">
                        Bagaimana TaskMaster lahir dari kebutuhan nyata untuk produktivitas yang lebih baik
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h3 class="text-2xl font-bold text-foreground mb-6">Dari Masalah ke Solusi</h3>
                        <div class="space-y-4 text-muted-foreground">
                            <p>
                                TaskMaster lahir dari frustrasi tim kami yang sering kehilangan track terhadap
                                tugas-tugas penting.
                                Kami mencoba berbagai aplikasi todo list yang ada, namun tidak ada yang benar-benar
                                memenuhi kebutuhan kami.
                            </p>
                            <p>
                                Kami membutuhkan sesuatu yang sederhana namun powerful, mudah digunakan namun
                                feature-rich,
                                dan yang terpenting - dapat diandalkan untuk mengelola produktivitas tim.
                            </p>
                            <p>
                                Setelah 2 tahun pengembangan dan testing dengan lebih dari 1000 beta users,
                                TaskMaster kini hadir sebagai solusi todo list yang kami impikan.
                            </p>
                        </div>
                    </div>

                    <div class="bg-background p-8 rounded-xl border border-border">
                        <div class="space-y-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                                    <span class="text-2xl font-bold text-primary">10K+</span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-foreground">Pengguna Aktif</h4>
                                    <p class="text-sm text-muted-foreground">Dipercaya oleh profesional</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-accent/10 rounded-full flex items-center justify-center">
                                    <span class="text-2xl font-bold text-accent">99.9%</span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-foreground">Uptime</h4>
                                    <p class="text-sm text-muted-foreground">Keandalan yang terjamin</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                                    <span class="text-2xl font-bold text-primary">4.9</span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-foreground">Rating Pengguna</h4>
                                    <p class="text-sm text-muted-foreground">Kepuasan yang tinggi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="bg-background py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-4">Pilih Paket Terbaik</h2>
                <p class="text-xl text-muted-foreground max-w-2xl mx-auto">
                    Mulai gratis dan upgrade sesuai kebutuhan Anda
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Free Plan -->
                <div class="bg-card border border-border rounded-xl p-8 hover:shadow-lg transition-shadow">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-foreground mb-2">Gratis</h3>
                        <div class="text-4xl font-bold text-foreground mb-2">Rp 0</div>
                        <p class="text-muted-foreground">Selamanya</p>
                    </div>

                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Hingga 50 tugas</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">3 proyek</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Sinkronisasi dasar</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Support email</span>
                        </li>
                    </ul>

                    <button
                        class="w-full border border-border text-foreground py-3 rounded-lg font-medium hover:bg-muted transition-colors">
                        Mulai Gratis
                    </button>
                </div>

                <!-- Pro Plan -->
                <div class="bg-card border-2 border-primary rounded-xl p-8 hover:shadow-lg transition-shadow relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span class="bg-primary text-primary-foreground px-4 py-1 rounded-full text-sm font-medium">
                            Paling Populer
                        </span>
                    </div>

                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-foreground mb-2">Pro</h3>
                        <div class="text-4xl font-bold text-foreground mb-2">Rp 99K</div>
                        <p class="text-muted-foreground">Per bulan</p>
                    </div>

                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Tugas unlimited</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Proyek unlimited</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Kolaborasi tim (5 anggota)</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Analitik produktivitas</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Priority support</span>
                        </li>
                    </ul>

                    <button
                        class="w-full bg-primary text-primary-foreground py-3 rounded-lg font-medium hover:bg-primary/90 transition-colors">
                        Pilih Pro
                    </button>
                </div>

                <!-- Enterprise Plan -->
                <div class="bg-card border border-border rounded-xl p-8 hover:shadow-lg transition-shadow">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-foreground mb-2">Enterprise</h3>
                        <div class="text-4xl font-bold text-foreground mb-2">Rp 299K</div>
                        <p class="text-muted-foreground">Per bulan</p>
                    </div>

                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Semua fitur Pro</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Tim unlimited</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Advanced analytics</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">Custom integrations</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-foreground">24/7 dedicated support</span>
                        </li>
                    </ul>

                    <button
                        class="w-full border border-border text-foreground py-3 rounded-lg font-medium hover:bg-muted transition-colors">
                        Hubungi Sales
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-primary py-20">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-primary-foreground mb-6 text-balance">
                Siap Meningkatkan Produktivitas Anda?
            </h2>
            <p class="text-xl text-primary-foreground/90 mb-8 max-w-2xl mx-auto text-pretty">
                Bergabunglah dengan ribuan profesional yang sudah merasakan manfaat TaskMaster
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button
                    class="bg-background text-foreground px-8 py-4 rounded-lg text-lg font-semibold hover:bg-background/90 transition-colors shadow-lg">
                    Mulai Gratis Sekarang
                </button>
                <button
                    class="border border-primary-foreground/20 text-primary-foreground px-8 py-4 rounded-lg text-lg font-medium hover:bg-primary-foreground/10 transition-colors">
                    Jadwalkan Demo
                </button>
            </div>
            <p class="text-sm text-primary-foreground/80 mt-4">Gratis 14 hari • Setup dalam 2 menit • Tidak perlu kartu
                kredit</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-foreground text-background py-16">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-primary-foreground" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold">TaskMaster</span>
                    </div>
                    <p class="text-background/80 mb-6">
                        Aplikasi todo list terbaik untuk meningkatkan produktivitas Anda dan tim.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-background/60 hover:text-background transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="#" class="text-background/60 hover:text-background transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z" />
                            </svg>
                        </a>
                        <a href="#" class="text-background/60 hover:text-background transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold mb-6">Produk</h4>
                    <ul class="space-y-3">
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Fitur</a></li>
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Harga</a></li>
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Demo</a></li>
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">API</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-6">Perusahaan</h4>
                    <ul class="space-y-3">
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Tentang Kami</a>
                        </li>
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Blog</a></li>
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Karir</a></li>
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-6">Dukungan</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-background/80 hover:text-background transition-colors">Help
                                Center</a></li>
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Dokumentasi</a></li>
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Status</a></li>
                        <li><a href="#"
                                class="text-background/80 hover:text-background transition-colors">Komunitas</a></li>
                    </ul>
                </div>
            </div>

            <div
                class="border-t border-background/20 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-background/60 text-sm">
                    © 2024 TaskMaster. Semua hak dilindungi.
                </p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#"
                        class="text-background/60 hover:text-background transition-colors text-sm">Kebijakan
                        Privasi</a>
                    <a href="#"
                        class="text-background/60 hover:text-background transition-colors text-sm">Syarat Layanan</a>
                    <a href="#"
                        class="text-background/60 hover:text-background transition-colors text-sm">Cookie</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
                // Close mobile menu if open
                const mobileMenu = document.getElementById('mobile-menu');
                if (!mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                }
            });
        });
    </script>
</body>

</html>
