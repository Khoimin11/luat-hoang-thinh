@extends('layouts.app')

@section('title', __('ui.search_results'))

@section('content')
  <section class="px-5 py-10 sm:px-8 md:py-12 xl:px-20" aria-labelledby="search-results-title">
    <div class="mx-auto flex max-w-7xl flex-col gap-8">
      <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-black/10 pb-5">
        <h1 id="search-results-title" class="min-w-0 text-xl font-medium wrap-break-word text-brand-black md:text-2xl">
          @if ($keyword !== '')
            {{ __('ui.search_keyword') }}: <span class="text-brand-red">“{{ $keyword }}”</span>
          @else
            {{ __('ui.search_results') }}
          @endif
        </h1>
        <p class="shrink-0 text-sm text-body-copy">{{ __('ui.search_count', ['count' => $posts->total()]) }}</p>
      </div>

      <nav class="flex gap-2 overflow-x-auto" aria-label="{{ __('ui.search_results') }}">
        @foreach (['' => __('ui.search_all'), 'linh-vuc' => __('ui.search_practice'), 'kien-thuc' => __('ui.search_knowledge')] as $tabScope => $label)
          <a href="{{ localized_route('search', $tabScope ? ['q' => $keyword, 'muc' => $tabScope] : ['q' => $keyword]) }}"
             @class(['shrink-0 rounded-full border px-3 py-2 text-sm font-medium whitespace-nowrap sm:px-5', 'border-transparent bg-[#173055] text-white' => ($scope ?? '') === $tabScope, 'border-black/10 text-brand-black hover:bg-[#f5f8f8]' => ($scope ?? '') !== $tabScope])
             @if (($scope ?? '') === $tabScope) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
      </nav>

      <div class="practice-detail-layout">
        <div class="practice-detail-main">
          @if ($searchError)
            <p class="text-body-copy" role="alert">{{ $searchError }}</p>
          @elseif ($posts->isNotEmpty())
            <div class="practice-detail-posts">
              @foreach ($posts as $post)
                <x-cards.blog-card
                  :image="asset($post->image ?: 'assets/images/Image-3.png')"
                  :image-alt="$post->image_alt ?? $post->title"
                  :title="$post->title"
                  :description="$post->excerpt"
                  :date="$post->published_at"
                  :href="localized_route('post-detail', ['slug' => $post->slug])"
                />
              @endforeach
            </div>
            <x-navigation.pagination
              :current-page="$posts->currentPage()"
              :last-page="$posts->lastPage()"
              :page-urls="$posts->getUrlRange(1, $posts->lastPage())"
            />
          @elseif ($hasKeyword)
            <p class="text-body-copy">{{ __('ui.search_empty') }}</p>
          @endif
        </div>
        <aside class="practice-detail-sidebar" aria-label="{{ __('ui.categories_related_posts') }}">
          @if ($scope !== 'kien-thuc')
            @include('partials.sidebar.services')
          @endif
          @if ($scope !== 'linh-vuc')
            @include('partials.sidebar.categories')
          @endif
          @include('partials.sidebar.consultation')
        </aside>
      </div>
    </div>
  </section>
@endsection
