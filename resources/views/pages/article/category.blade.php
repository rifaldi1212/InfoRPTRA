@extends('layouts.app')

@section('title', $category->city) {{-- city bukan title, karena di model fillable cuma ada city & slug --}}

@section('content')
    <div class="w-full mb-16 bg-[#F6F6F6]">
        <h1 class="text-center font-bold text-2xl p-24">{{ $category->city }}</h1>
    </div>

    <div class="flex flex-col gap-5 px-4 lg:px-14">
        <div class="grid sm:grid-cols-1 gap-5 lg:grid-cols-4">
            @foreach ($articles as $article)
                <a href="{{ route('article.show', $article->slug) }}">
                    <div
                        class="border border-slate-200 p-3 rounded-xl hover:border-primary hover:cursor-pointer transition duration-300 ease-in-out relative">
                        <div
                            class="bg-primary text-white rounded-full w-fit px-5 py-1 font-normal ml-2 mt-2 text-sm absolute">
                            {{ $article->cityCategory->city }}
                        </div>
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="" class="w-full rounded-xl mb-3"
                            style="height: 200px; object-fit: cover">
                        <p class="font-bold text-base mb-1">{{ $article->title }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="w-full flex items-center justify-center pt-12 mb-10">
            {{ $articles->links('pagination::tailwind') }}
        </div>
    </div>
@endsection
