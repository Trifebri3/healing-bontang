@extends('public.layouts.app')

@push('styles')
<style>
    .hero {
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #000;
        color: white;
    }
</style>
@endpush

@section('content')
    {{-- Section 1: Hero / Home --}}
    <section id="home">
        @include('public.content.secion1')
    </section>

    {{-- Iklan Section --}}
    <section id="iklan">
        @include('public.content.iklan')
    </section>

    {{-- Section 2: Paket Wisata --}}
    <section id="paket">
        @include('public.content.secion2')
    </section>

    {{-- Section 3: Destinasi Populer --}}
    <section id="destinasi">
        @include('public.content.secion3')
    </section>

    {{-- Section 4: Promo / Penawaran --}}
    <section id="unggul">
        @include('public.content.secion4')
    </section>

    {{-- Section 5: Tentang Kami --}}
    <section id="tentang">
        @include('public.content.secion5')
    </section>

    {{-- Section 6: Testimoni --}}
    <section id="galeri">
        @include('public.content.secion6')
    </section>

    {{-- Section 7: Galeri --}}
    <section id="galeri">
        @include('public.content.secion7')
    </section>

    {{-- Section 8: Blog / Artikel --}}
    <section id="promo">
        @include('public.content.secion8')
    </section>


    <section id="footer-info">
        @include('public.content.secion14')
    </section>


    {{-- Section 9: Layanan Kami --}}
    <section id="testimoni">
        @include('public.content.secion9')
    </section>

    {{-- Section 10: Mitra / Klien --}}
    <section id="mitra">
        {{-- @include('public.content.secion10') --}}
    </section>

    {{-- Section 11: Statistik --}}
    <section id="statistik">
        @include('public.content.secion11')
    </section>

    {{-- Section 12: FAQ --}}
    <section id="faq">
        @include('public.content.secion12')
    </section>


    {{-- Section 13: Kontak --}}
    <section id="kontak">
        @include('public.content.secion13')
    </section>

    {{-- Section 14: Footer / Info Tambahan --}}
    <section id="footer-info">
        {{--@include('public.content.secion14')-- }}
    </section>

    {{-- CTA Eco Tourism --}}
    <section id="cta-eco">
       {{--@include('public.content.ctaeco')-- }}
    </section>

    {{-- Client Section --}}
    <section id="client">
           {{--  @include('public.content.client')--}}
    </section>
@endsection
