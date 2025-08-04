@extends('layouts.main')

@section('content')
<section id="contact" class="contact">
    <div class="container" data-aos="fade-up">

        <div class="section-title">
            <h2>Kontak Kami</h2>
        </div>

        <div class="row">
            <div class="col-lg-6 d-flex" data-aos="fade-up">
                <div class="info-box">
                    <i class="bi bi-geo-alt-fill"></i>
                    <h3>Lokasi Desa</h3>
                    <div class="card-body p-2">
                        @if ($kontak->lokasi)
                        <iframe width="100%" height="400" frameborder="0" scrolling="no" marginheight="0"
                            marginwidth="0" id="gmap_canvas"
                            src="https://maps.google.com/maps?q={{ urlencode($kontak->lokasi) }}&t=&z=14&ie=UTF8&iwloc=B&output=embed"></iframe>
                        @else
                        <p>Lokasi tidak tersedia.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up">
                <div class="info-box mb-4" style="height: 250px;">
                    <div class="mx-auto pt-4">
                        <i class="bi bi-envelope-fill"></i>
                        <h3>Email Kami</h3>
                        <p>{{ $kontak->email ?? 'Email tidak tersedia' }}</p>
                    </div>
                </div>

                <div class="info-box" style="height: 250px;">
                    <div class="mx-auto pt-4">
                        <i class="bi bi-telephone-fill"></i>
                        <h3>Nomor HP Kami</h3>
                        <p>{{ $kontak->no_hp ?? 'Nomor HP tidak tersedia' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>@endsection