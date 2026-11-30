
@extends('layouts.app')

@section('title', 'Beranda — Sriwijaya Digital Solution')

@section('content')

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full z-50 bg-slate-950 border-b border-slate-700 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- LOGO -->
            <a href="#beranda" class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-2 font-bold">
                    S
                </div>
                <span class="font-bold text-white">
                    Sriwijaya <span class="text-amber-400">Digital</span>
                </span>
            </a>

            <!-- MENU -->
            <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="#beranda" class="text-slate-300 hover:text-white transition">Beranda</a>
                <a href="#tentang" class="text-slate-300 hover:text-white transition">Tentang</a>
                <a href="#layanan" class="text-slate-300 hover:text-white transition">Layanan</a>
                <a href="#portofolio" class="text-slate-300 hover:text-white transition">Portofolio</a>

                <a href="#kontak"
                   class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg transition">
                    Hubungi Kami
                </a>
            </div>

        </div>
    </div>
</nav>


<!-- 1. HERO SECTION -->
<section id="beranda" class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 text-white pt-32 pb-20 lg:pt-40 lg:pb-28 scroll-mt-16">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

        <span class="inline-block px-3 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-xs font-semibold uppercase tracking-wider mb-4">
            Solusi Teknologi Terintegrasi
        </span>

        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight max-w-4xl mx-auto">
            Akselerasi Bisnis Anda Bersama
            <span class="text-amber-400">Mitra Digital</span> Terpercaya
        </h1>

        <p class="mt-6 text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
            Kami membantu perusahaan merancang, membangun, dan mengelola sistem informasi berbasis web serta infrastruktur cloud berstandar industri.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-4">

            <a href="#layanan" class="px-6 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold shadow-lg transition">
                Jelajahi Layanan Kami
            </a>

            <a href="#portofolio" class="px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold transition">
                Lihat Portofolio Proyek
            </a>

        </div>

    </div>
</section>


<!-- 2. TENTANG KAMI -->
<section id="tentang" class="py-16 bg-white border-b border-slate-200 scroll-mt-16">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <div>

                <h2 class="text-sm font-bold text-blue-700 uppercase tracking-wider">
                    Tentang Perusahaan
                </h2>

                <h3 class="mt-2 text-3xl font-extrabold text-slate-900">
                    Mengapa Memilih Sriwijaya Digital?
                </h3>

                <p class="mt-4 text-slate-600 leading-relaxed">
                    Didirikan di Palembang, kami berfokus pada pengembangan perangkat lunak kustom yang dirancang khusus mengikuti proses bisnis unik setiap klien.
                </p>

                <div class="mt-6 grid grid-cols-3 gap-4 text-center border-t border-slate-100 pt-6">

                    <div>
                        <p class="text-3xl font-extrabold text-blue-700">
                            {{ $portfolios->count() }}+
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Proyek Tercatat</p>
                    </div>

                    <div>
                        <p class="text-3xl font-extrabold text-blue-700">
                            {{ $services->count() }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Layanan Inti</p>
                    </div>

                    <div>
                        <p class="text-3xl font-extrabold text-blue-700">
                            {{ $categories->count() }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Bidang Keahlian</p>
                    </div>

                </div>

            </div>

            <div class="bg-slate-100 rounded-2xl p-8 border border-slate-200">

                <h4 class="font-bold text-slate-900 text-lg mb-3">
                    Visi & Komitmen Kami
                </h4>

                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Menjadi pelopor ekosistem teknologi informasi yang memberdayakan instansi dan pelaku usaha lokal agar mampu bersaing di tingkat nasional maupun global.
                </p>

                <ul class="space-y-2 text-sm text-slate-700">
                    <li>✓ Arsitektur kode bersih dan mudah dikembangkan (Scalable MVC)</li>
                    <li>✓ Keamanan data berlapis dan pengujian menyeluruh</li>
                    <li>✓ Dokumentasi teknis lengkap dan pelatihan pengguna</li>
                </ul>

            </div>

        </div>

    </div>
</section>


<!-- 3. LAYANAN KAMI -->
<section id="layanan" class="py-16 bg-slate-50 scroll-mt-16">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-12">

            <h2 class="text-sm font-bold text-blue-700 uppercase tracking-wider">
                Katalog Layanan
            </h2>

            <h3 class="mt-2 text-3xl font-extrabold text-slate-900">
                Solusi Lengkap Kebutuhan IT Anda
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Menampilkan {{ $services->count() }} layanan profesional dari database kami.
            </p>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            @forelse($services as $service)

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 hover:shadow-md transition flex flex-col justify-between">

                    <div>

                        <div class="flex items-center justify-between mb-4">

                            <span class="text-xs font-semibold px-2.5 py-1 bg-blue-50 text-blue-700 rounded-md">
                                {{ $service->category->name }}
                            </span>

                            <span class="text-xs text-slate-400 font-mono">
                                #{{ $service->icon ?? 'service' }}
                            </span>

                        </div>

                        <h4 class="text-lg font-bold text-slate-900">
                            {{ $service->title }}
                        </h4>

                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                            {{ $service->description }}
                        </p>

                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100">

                        <a href="#kontak" class="text-xs font-semibold text-blue-700 hover:text-blue-900">
                            Tanya Layanan Ini →
                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-3 text-center py-12 bg-white rounded-xl border border-dashed border-slate-300">
                    <p class="text-slate-500 text-sm">
                        Belum ada data layanan yang tersedia di database.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>


<!-- 4. PORTFOLIO -->
<section id="portofolio" class="py-16 bg-white border-t border-slate-200 scroll-mt-16">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-12">

            <h2 class="text-sm font-bold text-blue-700 uppercase tracking-wider">
                Portofolio Proyek
            </h2>

            <h3 class="mt-2 text-3xl font-extrabold text-slate-900">
                Karya Terbaik yang Telah Kami Selesaikan
            </h3>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            @forelse($portfolios as $portfolio)

                <article class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200 flex flex-col justify-between">

                    <div>

                        <div class="h-44 bg-gradient-to-r from-blue-900 to-slate-800 flex items-center justify-center p-6 text-center">

                            <span class="text-white/90 font-bold text-base tracking-wide">
                                {{ $portfolio->title }}
                            </span>

                        </div>

                        <div class="p-6">

                            <div class="flex items-center justify-between text-xs text-slate-500 mb-2">

                                <span class="font-semibold text-blue-700">
                                    {{ $portfolio->category->name }}
                                </span>

                                <span>
                                    {{ $portfolio->completed_date->format('d M Y') }}
                                </span>

                            </div>

                            <h4 class="text-lg font-bold text-slate-900">
                                {{ $portfolio->title }}
                            </h4>

                            <p class="text-xs font-medium text-slate-500 mt-1">
                                Klien: {{ $portfolio->client_name }}
                            </p>

                            <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                                {{ $portfolio->description }}
                            </p>

                        </div>

                    </div>

                    <div class="px-6 pb-5 pt-3 border-t border-slate-200/70 flex justify-between items-center">

                        @if($portfolio->project_url)

                            <a href="{{ $portfolio->project_url }}" target="_blank" class="text-xs font-semibold text-blue-700 hover:underline">
                                Kunjungi Proyek ↗
                            </a>

                        @else

                            <span class="text-xs text-slate-400 italic">
                                Proyek Internal (Non-Publik)
                            </span>

                        @endif

                    </div>

                </article>

            @empty

                <div class="col-span-3 text-center py-12 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                    <p class="text-slate-500 text-sm">
                        Belum ada data portofolio yang ditambahkan.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>


<!-- 5. HUBUNGI KAMI -->
<section id="kontak" class="py-16 bg-slate-900 text-white scroll-mt-16">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10">

            <h2 class="text-sm font-bold text-amber-400 uppercase tracking-wider">
                Hubungi Kami
            </h2>

            <h3 class="mt-2 text-3xl font-extrabold">
                Mulai Diskusikan Proyek Anda Hari Ini
            </h3>

            <p class="mt-2 text-sm text-slate-400">
                Silakan isi formulir di bawah ini untuk menghubungi tim kami.
            </p>

        </div>


        <!-- PESAN BERHASIL -->
        @if(session('success'))

            <div class="mb-6 p-4 rounded-xl bg-emerald-500/20 border border-emerald-400 text-emerald-200 text-sm font-medium">
                ✓ {{ session('success') }}
            </div>

        @endif


        <!-- FORM KONTAK -->
        <form action="{{ route('contact.store') }}" method="POST" class="bg-slate-800/90 p-8 rounded-2xl border border-slate-700 shadow-xl space-y-5">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- NAMA -->
                <div>

                    <label for="sender_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                        Nama Lengkap *
                    </label>

                    <input type="text" id="sender_name" name="sender_name" value="{{ old('sender_name') }}"
                           placeholder="Contoh: Rahmat Hidayat"
                           class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border @error('sender_name') border-rose-500 @else border-slate-700 @enderror text-white text-sm focus:outline-none focus:border-blue-500">

                    @error('sender_name')
                        <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                    @enderror

                </div>


                <!-- EMAIL -->
                <div>

                    <label for="sender_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                        Alamat Email *
                    </label>

                    <input type="email" id="sender_email" name="sender_email" value="{{ old('sender_email') }}"
                           placeholder="nama@perusahaan.com"
                           class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border @error('sender_email') border-rose-500 @else border-slate-700 @enderror text-white text-sm focus:outline-none focus:border-blue-500">

                    @error('sender_email')
                        <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                    @enderror

                </div>

            </div>


            <!-- SUBJEK -->
            <div>

                <label for="subject" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                    Subjek / Keperluan *
                </label>

                <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                       placeholder="Contoh: Konsultasi Pembuatan Aplikasi ERP"
                       class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border @error('subject') border-rose-500 @else border-slate-700 @enderror text-white text-sm focus:outline-none focus:border-blue-500">

                @error('subject')
                    <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                @enderror

            </div>


            <!-- ISI PESAN -->
            <div>

                <label for="message_body" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                    Detail Pesan / Kebutuhan Proyek *
                </label>

                <textarea id="message_body" name="message_body" rows="4"
                          placeholder="Tuliskan gambaran kebutuhan sistem atau pertanyaan Anda..."
                          class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border @error('message_body') border-rose-500 @else border-slate-700 @enderror text-white text-sm focus:outline-none focus:border-blue-500">{{ old('message_body') }}</textarea>

                @error('message_body')
                    <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                @enderror

            </div>


            <!-- TOMBOL KIRIM -->
            <div class="pt-2">

                <button type="submit" class="w-full md:w-auto px-8 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm shadow-lg transition">
                    Kirim Pesan Sekarang
                </button>

            </div>

        </form>

    </div>
</section>


<!-- 6. FOOTER -->
<footer class="bg-slate-950 text-slate-400 pt-12 pb-6">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-10">

            <!-- TENTANG KAMI -->
            <div>

                <div class="flex items-center gap-2 mb-4">

                    <div class="bg-blue-600 text-white rounded-lg p-2 font-bold">
                        S
                    </div>

                    <h3 class="text-white font-bold text-lg">
                        Sriwijaya Digital Solution
                    </h3>

                </div>

                <p class="text-sm leading-relaxed">
                    Mitra rekayasa perangkat lunak, sistem informasi kustom,
                    dan audit keamanan teknologi digital di Palembang,
                    Sumatera Selatan.
                </p>

            </div>


            <!-- TAUTAN CEPAT -->
            <div>

                <h3 class="text-white font-bold text-sm uppercase mb-4">
                    Tautan Cepat
                </h3>

                <ul class="space-y-2 text-sm">

                    <li>
                        <a href="#beranda" class="hover:text-blue-400 transition">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="#tentang" class="hover:text-blue-400 transition">
                            Tentang Perusahaan
                        </a>
                    </li>

                    <li>
                        <a href="#layanan" class="hover:text-blue-400 transition">
                            Katalog Layanan
                        </a>
                    </li>

                    <li>
                        <a href="#portofolio" class="hover:text-blue-400 transition">
                            Portofolio Proyek
                        </a>
                    </li>

                    <li>
                        <a href="#kontak" class="hover:text-blue-400 transition">
                            Konsultasi Proyek
                        </a>
                    </li>

                </ul>

            </div>


            <!-- KONTAK RESMI -->
            <div>

                <h3 class="text-white font-bold text-sm uppercase mb-4">
                    Kontak Resmi
                </h3>

                <ul class="space-y-3 text-sm">

                    <li>
                        <span class="text-blue-500">●</span>
                        Palembang, Sumatera Selatan
                    </li>

                    <li>
                        <span class="text-blue-500">✉</span>
                        sriwijayadigital.co.id
                    </li>

                    <li>
                        <span class="text-blue-500">☎</span>
                        +62 711 1234 5678
                    </li>

                </ul>

            </div>

        </div>


        <!-- COPYRIGHT -->
        <div class="border-t border-slate-800 pt-5 flex flex-col md:flex-row justify-between gap-3 text-xs">

            <p>
                © {{ date('Y') }} Sriwijaya Digital Solution. All rights reserved.
            </p>

            <p>
                Praktikum Rekayasa Web — Full-Stack Laravel
            </p>

        </div>

    </div>

</footer>


<!-- 7. FLOATING WHATSAPP BUTTON -->
<a href="https://wa.me/62878995850699"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Hubungi kami melalui WhatsApp"
   class="fixed bottom-6 right-6 z-50 flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-full shadow-xl transition duration-300 hover:scale-105">

    <span class="text-xl">☎</span>
    <span class="font-semibold text-sm">WhatsApp</span>

</a>

@endsection
