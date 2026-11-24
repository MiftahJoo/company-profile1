
@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="fw-bold">Tentang Kami</h1>
            <p class="text-secondary">
                Mengenal Nusantara Digital Solution
            </p>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-md-12">
                <h3 class="fw-bold">Profil Perusahaan</h3>
                <p>
                    Nusantara Digital Solution merupakan perusahaan
                    yang bergerak di bidang teknologi informasi.
                    Kami menyediakan layanan pengembangan website,
                    pengelolaan server, dan keamanan sistem informasi.
                </p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card p-4 h-100 shadow-sm">
                    <h4 class="fw-bold">Visi</h4>
                    <p>
                        Menjadi perusahaan teknologi informasi
                        yang inovatif dan terpercaya.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card p-4 h-100 shadow-sm">
                    <h4 class="fw-bold">Misi</h4>
                    <p>
                        Memberikan solusi teknologi yang berkualitas,
                        meningkatkan keamanan sistem, dan membantu
                        perkembangan digital perusahaan.
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center mb-4">
            <h3 class="fw-bold">Tim Engineer</h3>
            <p class="text-secondary">
                Tim profesional di bidang teknologi informasi.
            </p>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card p-4 shadow-sm h-100">
                    <h5>Web Developer</h5>
                    <p class="text-secondary">
                        Bertanggung jawab mengembangkan website.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow-sm h-100">
                    <h5>System Engineer</h5>
                    <p class="text-secondary">
                        Bertanggung jawab mengelola server dan sistem.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow-sm h-100">
                    <h5>Security Engineer</h5>
                    <p class="text-secondary">
                        Bertanggung jawab menjaga keamanan sistem.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
