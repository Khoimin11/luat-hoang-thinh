@extends('layouts.app')

@section('title', __('ui.company_name'))

@section('content')
  {{-- Section: HomeHero --}}
  @php
    $slides = [
      'assets/images/home-hero-slider-1.png',
      'assets/images/home-hero-slider-2.png',
      'assets/images/home-hero-slider-3.png',
    ];
  @endphp
  
  <section class="home-hero" aria-labelledby="home-hero-title" data-home-slider>
    <div class="home-hero-viewport swiper" aria-hidden="true">
      <div class="home-hero-track swiper-wrapper">
        @foreach ($slides as $image)
          <div class="home-hero-slide swiper-slide">
            <img src="{{ asset($image) }}" alt="" width="1832" height="859" loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if ($loop->first) fetchpriority="high" @endif>
          </div>
        @endforeach
      </div>
    </div>
    <div class="home-hero-shade" aria-hidden="true"></div>
    <div class="home-hero-container">
      <div class="home-hero-copy">
        <div class="home-hero-brand">
          <p class="home-hero-eyebrow">{{ __('ui.home_hero_eyebrow') }}</p>
          <h1 id="home-hero-title">{{ __('ui.company_name') }}</h1>
          <p class="home-hero-tagline">{{ __('ui.home_hero_tagline') }}</p>
        </div>
        <p class="home-hero-description">{{ __('ui.home_hero_description') }}</p>
        <div class="home-hero-actions">
          <a class="home-hero-booking" href="{{ localized_route('contact') }}#contact-message-title">{{ __('ui.book_consultation') }}</a>
          <a class="home-hero-contact" href="tel:0913849072">{{ __('ui.call_lawyer') }}</a>
        </div>
      </div>
    </div>
  </section>

  {{-- Section: ValuePropsImages --}}
  <section class="home-value-images" aria-label="{{ __('ui.home_value_images') }}">
    <div class="home-value-images-carousel swiper" data-value-props-carousel role="region" aria-label="{{ __('ui.home_values_carousel') }}" aria-roledescription="carousel">
      <div class="home-value-images-grid swiper-wrapper">
      @foreach ([
        ['value-props-1.png', __('ui.home_value_alt_1')],
        ['value-props-2.png', __('ui.home_value_alt_2')],
        ['value-props-3.png', __('ui.home_value_alt_3')],
      ] as [$image, $description])
        <div class="swiper-slide">
          <img src="{{ asset('assets/images/'.$image) }}" alt="{{ $description }}" width="1448" height="1086" loading="lazy">
        </div>
      @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </section>
  {{-- Section: PracticeAreas --}}
  <section class="home-practice" aria-labelledby="home-practice-title">
    <div class="home-practice-container">
      <div class="home-practice-header">
        <div>
          <p class="home-practice-eyebrow"><span>{{ __('ui.legal_services_eyebrow') }}</span></p>
          <h2 id="home-practice-title">{{ __('ui.main_practice_areas') }} <img src="{{ asset('assets/icons/2970777 1.svg') }}" alt="" width="32" height="32" loading="lazy"></h2>
        </div>
        <x-buttons.view-more-button :href="localized_route('practice-areas')" />
      </div>
      <div class="home-practice-layout">
        <div class="home-practice-grid">
          @forelse ($practiceAreas as $area)
            <x-cards.practice-area-card
              :href="localized_route('practice-areas.show', ['slug' => $area->slug])"
              :image="asset($area->image)"
              :icon="$area->icon ? asset($area->icon) : null"
              :title="$area->home_title ?? $area->name"
              :description="$area->description"
            />
          @empty
            <p>{{ __('ui.practice_empty') }}</p>
          @endforelse
          <x-buttons.view-more-button class="cards-view-more" :href="localized_route('practice-areas')" />
        </div>
        <aside class="home-practice-reasons" aria-labelledby="home-practice-reasons-title" style="--practice-background: url('{{ asset('assets/images/home-practice-reason-bg-img.png') }}')">
          <p class="home-practice-reasons-eyebrow">{{ __('ui.why_choose') }}</p>
          <h3 id="home-practice-reasons-title">{{ __('ui.why_choose_company') }}</h3>
          <ul>
            @foreach ([
              __('ui.home_reason_1'),
              __('ui.home_reason_2'),
              __('ui.home_reason_3'),
              __('ui.home_reason_4'),
              __('ui.home_reason_5'),
            ] as $reason)
              <li><span aria-hidden="true"><img src="{{ asset('assets/icons/check.svg') }}" alt="" width="12" height="12" loading="lazy"></span>{{ $reason }}</li>
            @endforeach
          </ul>
          <a class="home-practice-contact" href="{{ localized_route('about') }}#tu-van">{{ __('ui.contact_now') }} <img src="{{ asset('assets/icons/arrow-right.svg') }}" alt="" width="16" height="16" loading="lazy"></a>
        </aside>
      </div>
    </div>
  </section>
  {{-- Section: NewsArticles --}}
  <section class="home-news" aria-labelledby="home-news-title">
    <div class="home-news-container">
      <div class="home-news-header">
        <div>
          <p class="home-news-eyebrow"><span>{{ __('ui.news_and_articles') }}</span></p>
          <h2 id="home-news-title">{{ __('ui.home_news_heading') }} <img src="{{ asset('assets/icons/2970777 1.svg') }}" alt="" width="32" height="32" loading="lazy"></h2>
        </div>
        <x-buttons.view-more-button :href="localized_route('news')" />
      </div>
      @if ($featuredPosts->isNotEmpty())
      <div class="article-related-carousel" data-related-posts-slider>
        <div class="article-related-viewport swiper">
          <div class="swiper-wrapper">
            @foreach ($featuredPosts as $post)
              <x-cards.blog-card
                class="swiper-slide"
                :image="$post->image ? asset($post->image) : asset('assets/images/Image-3.png')"
                :image-alt="$post->image_alt ?? $post->title"
                :title="$post->title"
                :description="$post->excerpt"
                :date="$post->published_at"
                :href="localized_route('post-detail', ['slug' => $post->slug])"
              />
            @endforeach
          </div>
        </div>
        <button class="article-related-arrow article-related-prev" type="button" aria-label="{{ __('ui.previous_post') }}" disabled>
          <img src="{{ asset('assets/icons/button-previous-slide.png') }}" alt="" width="56" height="56" loading="lazy">
        </button>
        <button class="article-related-arrow article-related-next" type="button" aria-label="{{ __('ui.next_post') }}" disabled>
          <img src="{{ asset('assets/icons/button-next-slide.png') }}" alt="" width="56" height="56" loading="lazy">
        </button>
      </div>
      @else
        <p class="mt-8">{{ __('ui.no_posts') }}</p>
      @endif
      <x-buttons.view-more-button class="cards-view-more" :href="localized_route('news')" />
    </div>
  </section>
@endsection
