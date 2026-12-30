@extends('layouts.app')

@section('title', $area->menu_label ?: $area->name)

@section('content')
  {{-- Section: Hero --}}
  <x-heroes.hero-page-1
    :title="$area->hero_title ?: $area->name"
    heading-id="practice-area-title"
    :image="asset($area->hero_image ?: 'assets/images/hero-img-practice-area-detail.png')"
    image-width="1920"
    image-height="650"
    :breadcrumbs="[
      ['label' => __('ui.home'), 'url' => localized_route('home')],
      ['label' => __('ui.practice_areas'), 'url' => localized_route('practice-areas')],
      ['label' => $area->menu_label ?: $area->name],
    ]"
  />

  {{-- Section: Content --}}
  <section class="practice-detail practice-detail-layout" aria-labelledby="practice-posts-title">
    {{-- Section: Articles --}}
    <div class="practice-detail-main">
      <h2 id="practice-posts-title" class="practice-detail-heading">{{ __('ui.posts') }}</h2>
      <div class="practice-detail-posts">
        @forelse ($posts as $post)
          <x-cards.blog-card
            :image="asset($post->image ?: 'assets/images/Image-3.png')"
            :image-alt="$post->image_alt ?? $post->title"
            :title="$post->title"
            :description="$post->excerpt"
            :date="$post->published_at"
            :href="localized_route('post-detail', ['slug' => $post->slug])"
          />
        @empty
          <p>{{ __('ui.no_posts') }}</p>
        @endforelse
      </div>

      {{-- Section: Pagination --}}
      <x-navigation.pagination
        :current-page="$posts->currentPage()"
        :last-page="$posts->lastPage()"
        :page-urls="$posts->getUrlRange(1, $posts->lastPage())"
      />
    </div>

    {{-- Section: Sidebar --}}
    <aside class="practice-detail-sidebar" aria-label="{{ __('ui.services_related_posts') }}">
      @include('partials.sidebar.services')
      @include('partials.sidebar.latest-posts', ['posts' => $latestPosts])
      @include('partials.sidebar.consultation')
    </aside>
  </section>

  {{-- Section: Contact --}}
  @include('partials.contact-section')
@endsection
