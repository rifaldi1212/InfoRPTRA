@extends('layouts.app')

@section('title', 'InfoRPTRA | Mengetahui RPTRA Online')

@section('content')
    <!-- swiper -->
    <div class="swiper mySwiper mt-9">
        <div class="swiper-wrapper">
            @foreach ($banners as $banner)
                <div class="swiper-slide">
                    <a href="{{ route('article.show', ['slug' => $banner->article->slug]) }}" class="block">
                        <div class="relative flex flex-col gap-1 justify-end p-3 h-72 rounded-xl bg-cover bg-center overflow-hidden"
                            style="background-image: url('{{ asset('storage/' . $banner->article->thumbnail) }}')">
                            <div
                                class="absolute inset-x-0 bottom-0 h-full bg-gradient-to-t from-[rgba(0,0,0,0.4)] to-[rgba(0,0,0,0)] rounded-b-xl">
                            </div>
                            <div class="relative z-10 mb-3" style="padding-left: 10px;">
                                <div class="bg-primary text-white text-xs rounded-lg w-fit px-3 py-1 font-normal mt-3">
                                    {{ $banner->article->cityCategory->city }}
                                </div>
                                <p class="text-3xl font-semibold text-white mt-1">{{ $banner->article->title }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Berita Unggulan -->
    @foreach ($featureds as $city => $articles)
        <div class="flex flex-col px-14 mt-10">
            <div class="flex flex-col md:flex-row justify-between items-center w-full mb-6">
                <div class="font-bold text-2xl text-center md:text-left">
                    <p>RPTRA</p>
                    <p>{{ $city }}</p>
                </div>
                <a href="{{ route('article.category', $articles->first()->cityCategory->slug) }}"
                    class="bg-primary px-5 py-2 rounded-full text-white font-semibold mt-4 md:mt-0 h-fit">
                    Lihat Semua
                </a>
            </div>
            <div class="grid sm:grid-cols-1 gap-5 lg:grid-cols-4">
                @foreach ($articles as $featured)
                    <a href="{{ route('article.show', ['slug' => $featured->slug]) }}">
                        <div class="border border-slate-200 p-3 rounded-xl hover:border-primary hover:cursor-pointer transition duration-300 ease-in-out"
                            style="height: 100%;">
                            <div
                                class="bg-primary text-white rounded-full w-fit px-5 py-1 font-normal ml-2 mt-2 text-sm absolute">
                                {{ $featured->cityCategory->city }}
                            </div>
                            <img src="{{ asset('storage/' . $featured->thumbnail) }}" alt=""
                                class="w-full rounded-xl mb-3" style="height: 200px; object-fit: cover;">
                            <p class="font-bold text-base mb-1">{{ $featured->title }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach

@endsection
