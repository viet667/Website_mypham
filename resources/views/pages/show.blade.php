@extends('layouts.app')
@section('title', $page['title'])

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-6">

        {{-- Menu bên trái --}}
        <aside class="w-full md:w-60 flex-shrink-0">
            <div class="bg-white rounded-2xl shadow-sm p-5">
                @foreach(['Chính sách', 'Hỗ trợ'] as $group)
                    <h3 class="font-semibold text-gray-800 text-sm mb-2 {{ !$loop->first ? 'mt-5' : '' }}">{{ $group }}</h3>
                    <ul class="space-y-1">
                        @foreach($pages as $key => $p)
                            @if($p['group'] === $group)
                            <li>
                                <a href="{{ route('pages.show', $key) }}"
                                   class="block px-3 py-2 rounded-xl text-sm transition
                                          {{ $key === $slug ? 'bg-pink-50 text-pink-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                                    {{ $p['title'] }}
                                </a>
                            </li>
                            @endif
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </aside>

        {{-- Nội dung --}}
        <div class="flex-1 bg-white rounded-2xl shadow-sm p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ $page['title'] }}</h1>

            @foreach($page['sections'] as $section)
                <h2 class="font-semibold text-gray-900 mt-6 mb-2">{{ $section['heading'] }}</h2>

                @if(isset($section['text']))
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $section['text'] }}</p>
                @endif

                @if(isset($section['items']))
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600 text-sm leading-relaxed">
                        @foreach($section['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif
            @endforeach
        </div>
    </div>
</div>
@endsection
