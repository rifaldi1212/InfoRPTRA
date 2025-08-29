@extends('layouts.app')

@section('title', $article->title ?? 'Detail Artikel')

@section('content')
    <div class="flex flex-col px-4 lg:px-14 mt-10">
        <!-- Judul Artikel -->
        <div class="font-bold text-xl lg:text-2xl mb-6 text-center lg:text-left">
            <p>{{ $article->title ?? 'Judul Tidak Tersedia' }}</p>
        </div>

        <div class="flex flex-col lg:flex-row w-full gap-10">
            <!-- Berita Utama -->
            <div class="lg:w-8/12">
                @if (!empty($article->thumbnail) && file_exists(public_path('storage/' . $article->thumbnail)))
                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title ?? 'Thumbnail' }}"
                        class="w-full max-h-96 rounded-xl object-cover mb-6">
                @else
                    <img src="{{ asset('images/no-image.jpg') }}" alt="No Image"
                        class="w-full max-h-96 rounded-xl object-cover mb-6">
                @endif

                {!! $article->content ?? '<p>Tidak ada konten untuk artikel ini.</p>' !!}
            </div>

            <!-- Berita Terbaru -->
            <div class="lg:w-4/12 flex flex-col gap-10">
                <div class="sticky top-24 z-40">
                    <p class="font-bold mb-8 text-xl lg:text-2xl">RPTRA Terdekat Lainnya</p>
                    <div class="gap-5 flex flex-col">
                        @forelse ($articles as $a)
                            <a href="{{ route('article.show', ['slug' => $a->slug]) }}">
                                <div
                                    class="flex gap-3 border border-slate-300 hover:border-primary p-3 rounded-xl relative">

                                    <!-- Kategori -->
                                    <div
                                        class="bg-primary text-white rounded-full w-fit px-5 py-1 ml-2 mt-2 font-normal text-xs absolute">
                                        {{ $a->cityCategory->city ?? 'Kategori' }}
                                    </div>

                                    <!-- Konten Artikel -->
                                    <div class="flex gap-3 flex-col lg:flex-row">
                                        <div style="width: 200px; height: 120px; flex-shrink: 0;">
                                            @if (!empty($a->thumbnail) && file_exists(public_path('storage/' . $a->thumbnail)))
                                                <img src="{{ asset('storage/' . $a->thumbnail) }}" alt="{{ $a->title }}"
                                                    style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                            @else
                                                <img src="{{ asset('images/no-image.jpg') }}" alt="No Image"
                                                    style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                            @endif
                                        </div>

                                        <div>
                                            <p class="font-bold text-sm lg:text-base">{{ $a->title }}</p>
                                            <p class="text-slate-400 mt-2 text-sm lg:text-xs">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($a->content), 60, '...') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <p class="text-slate-400">Belum ada berita terbaru.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
        @if ($article->latitude && $article->longitude)
            <div id="map" style="height: 400px; width: 100%;" class="my-6 rounded-xl"></div>

            <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}"></script>
            <script>
                function initMap() {
                    var position = {
                        lat: parseFloat("{{ $article->latitude }}"),
                        lng: parseFloat("{{ $article->longitude }}")
                    };

                    var map = new google.maps.Map(document.getElementById('map'), {
                        zoom: 15,
                        center: position,
                    });

                    new google.maps.Marker({
                        position: position,
                        map: map,
                        title: "{{ $article->title }}"
                    });
                }

                document.addEventListener("DOMContentLoaded", initMap);
            </script>
        @endif

    </div>
@endsection
