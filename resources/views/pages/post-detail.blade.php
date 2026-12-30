@extends('layouts.app')

@section('title', $post->title)

@section('content')
  {{-- Section: ArticleBreadcrumb --}}
  <nav class="article-breadcrumb" aria-label="{{ __('ui.breadcrumb') }}">
    <ol>
      @foreach ($breadcrumbs as $breadcrumb)
        @unless ($loop->first)
          <li aria-hidden="true">/</li>
        @endunless
        @if (isset($breadcrumb['url']))
          <li><a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a></li>
        @else
          <li aria-current="page">{{ $breadcrumb['label'] }}</li>
        @endif
      @endforeach
    </ol>
  </nav>

  {{-- Section: Article — tiêu đề, nội dung và sidebar trong cùng khung bài viết. --}}
  <section class="article-section" aria-labelledby="article-title">
    <div class="article-container">
      {{-- Section: ArticleHeader --}}
      <header class="article-heading">
        <h1 id="article-title">{{ $post->title }}</h1>
        <div class="article-heading-meta">
          <div class="article-heading-date">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#737373" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3" y="4" width="18" height="18" rx="2"/>
              <path d="M8 2v4m8-4v4M3 10h18m-13 4h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/>
            </svg>
            <time datetime="{{ $post->published_at->format('Y-m-d') }}">{{ $post->published_at->format('d/m/Y') }}</time>
          </div>
          {{-- Cụm chia sẻ: dựng giao diện trước. --}}
          <div class="article-heading-share" role="group" aria-label="{{ __('ui.share_article') }}">
            <span>{{ __('ui.share') }}</span>
            @foreach ([['link-icon.svg', __('ui.copy_link')], ['fb-icon.svg', __('ui.share_facebook')], ['insta-icon.svg', __('ui.share_instagram')]] as [$icon, $label])
              <button type="button" disabled aria-label="{{ $label }}"><img src="{{ asset('assets/icons/'.$icon) }}" alt="" width="16" height="16"></button>
            @endforeach
          </div>
        </div>
      </header>

      {{-- Section: ArticleBody --}}
      <div class="article-body-layout">
        <div class="article-body-content">
          {{-- Section: ArticleTableOfContents --}}
          @if ($toc)
          <nav class="article-toc" data-article-toc data-turbo="false" data-expand-label="{{ __('ui.expand_contents') }}" data-collapse-label="{{ __('ui.collapse_contents') }}" aria-labelledby="article-toc-title">
            <div class="article-toc-header">
              <h2 id="article-toc-title">{{ __('ui.table_of_contents') }}</h2>
              <button class="article-toc-toggle" type="button" aria-expanded="true" aria-controls="article-toc-content" aria-label="{{ __('ui.collapse_contents') }}">
                <img src="{{ asset('assets/icons/muc-luc-icon.png') }}" alt="" width="32" height="32">
              </button>
            </div>
            <div id="article-toc-content" class="article-toc-content">
            <ol class="article-toc-list">
              @foreach ($toc as $item)
                <li>
                  <a href="#{{ $item['id'] }}">{{ $item['title'] }}</a>
                  @if ($item['children'])
                    <ol class="article-toc-sublist">
                      @foreach ($item['children'] as $child)
                        <li><a href="#{{ $child['id'] }}">{{ $loop->parent->iteration }}.{{ $loop->iteration }}. {{ $child['title'] }}</a></li>
                      @endforeach
                    </ol>
                  @endif
                </li>
              @endforeach
            </ol>
            </div>
          </nav>
          @endif

          {{-- Section: ArticleContent --}}
          <article class="article-prose" aria-label="{{ __('ui.article_content') }}">
            @if ($content !== '')
              {!! $content !!}
            @else
              <p>{{ __('ui.article_content_empty') }}</p>
            @endif
          </article>
        </div>

        {{-- Section: ArticleSidebar --}}
        <aside class="article-sidebar" aria-label="{{ __('ui.latest_posts_and_services') }}">
          @include('partials.sidebar.latest-posts', ['posts' => $latestPosts])
          @if ($isPractice)
            @include('partials.sidebar.services')
          @else
            @include('partials.sidebar.categories')
          @endif
          @include('partials.sidebar.consultation')
        </aside>
      </div>
    </div>
  </section>

  {{-- Section: RelatedArticles --}}
  <section class="home-news article-related" aria-labelledby="article-related-title">
    <div class="home-news-container">
      <div class="home-news-header">
        <h2 id="article-related-title">{{ __('ui.related_posts') }} <img src="{{ asset('assets/icons/2970777 1.svg') }}" alt="" width="32" height="32" loading="lazy"></h2>
        <x-buttons.view-more-button :href="$listUrl" />
      </div>
      @if ($relatedPosts->isNotEmpty())
      <div class="article-related-carousel" data-related-posts-slider>
        <div class="article-related-viewport swiper">
          <div class="swiper-wrapper">
          @foreach ($relatedPosts as $relatedPost)
            <x-cards.blog-card
              class="swiper-slide"
              :image="asset($relatedPost->image ?: 'assets/images/Image-3.png')"
              :image-alt="$relatedPost->image_alt ?? $relatedPost->title"
              :title="$relatedPost->title"
              :description="$relatedPost->excerpt"
              :date="$relatedPost->published_at"
              :href="localized_route('post-detail', ['slug' => $relatedPost->slug])"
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
        <div class="article-related-pagination swiper-pagination"></div>
      </div>
      @else
        <p class="mt-8">{{ __('ui.related_posts_empty') }}</p>
      @endif
    </div>
  </section>

  {{-- Section: Contact --}}
  @include('partials.contact-section')
@endsection
