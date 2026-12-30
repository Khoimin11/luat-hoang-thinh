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
            {{ __('ui.posts') }}
          @endif
        </h1>
        <p class="shrink-0 text-sm text-body-copy">{{ __('ui.search_count', ['count' => $posts->total()]) }}</p>
      </div>

      @if ($posts->isNotEmpty())
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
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
      @else
        <div class="rounded-3xl border border-black/10 bg-[#f5f8f8] px-6 py-14 text-center">
          <svg class="mx-auto mb-5 text-[#017b81]" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/></svg>
          <h3 class="text-xl font-medium text-brand-black">{{ __('ui.search_empty') }}</h3>
          <p class="mt-3 text-body-copy">{{ __('ui.search_empty_hint') }}</p>
        </div>
      @endif
    </div>
  </section>
@endsection
