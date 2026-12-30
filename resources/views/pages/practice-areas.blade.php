@extends('layouts.app')

@section('title', __('ui.practice_areas'))

@section('content')
  {{-- Section: PageHero --}}
  <x-heroes.hero-page-1
    class="practice-areas-hero"
    :title="__('ui.practice_areas')"
    :image="asset('assets/images/hero-img-practice-areas.png')"
    image-width="1920"
    image-height="650"
  />

  {{-- Section: PracticeAreas --}}
  <section class="practice-areas-section" aria-label="{{ __('ui.practice_list_label') }}">
    <p class="practice-areas-intro">{{ __('ui.practice_list_intro', ['count' => $practiceAreas->count()]) }}</p>
    <div class="practice-areas-grid">
      @forelse ($practiceAreas as $area)
        <x-cards.practice-area-card
          :href="localized_route('practice-areas.show', ['slug' => $area->slug])"
          :image="asset($area->image)"
          image-width="413"
          image-height="150"
          :icon="$area->icon ? asset($area->icon) : null"
          :title="$area->name"
          :description="$area->description"
        />
      @empty
        <p>{{ __('ui.practice_empty') }}</p>
      @endforelse
    </div>
  </section>

  {{-- Section: Contact --}}
  @include('partials.contact-section')
@endsection
