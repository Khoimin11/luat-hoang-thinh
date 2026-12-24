@extends('layouts.app')

@section('title', __('ui.team'))

@section('content')
  {{-- Header và footer dùng chung từ layouts.app. --}}

  {{-- Section: Hero --}}
  <x-heroes.hero-page-2
    :title="__('ui.team')"
    heading-id="team-title"
    :breadcrumbs="[
      ['label' => __('ui.home'), 'url' => localized_route('home')],
      ['label' => __('ui.team')],
    ]"
  />

  {{-- Section: IntroductionAndFilters --}}
  <section class="team-intro-section" aria-label="{{ __('ui.team_intro_label') }}">
    <div class="team-intro-container">
      <div class="team-intro-copy">
        <p class="team-intro-description">{{ __('ui.team_intro') }}</p>
        <p class="team-intro-note">{{ __('ui.team_note') }}</p>
      </div>

      {{-- Section: TeamFilters — chỉ giao diện, chưa có chức năng lọc. --}}
      <div class="team-filters" role="group" aria-label="{{ __('ui.team_filters') }}">
        @foreach ([__('ui.team_filter_all'), __('ui.team_filter_managing'), __('ui.team_filter_member'), __('ui.team_filter_specialist')] as $filter)
          <button class="team-filter {{ $loop->first ? 'is-active' : '' }}" type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" disabled>{{ $filter }}</button>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Section: LawyerList --}}
  <section class="team-list-section" aria-label="{{ __('ui.team_list') }}">
    <div class="team-list-grid">
      @forelse ($lawyers as $lawyer)
        <x-cards.profile-card
          :photo="asset($lawyer->photo)"
          :role="$lawyer->position"
          :name="$lawyer->name"
          :experience="$lawyer->experience"
          :specialties="$lawyer->specialties"
          :social-links="[
            'facebook' => $lawyer->facebook_url,
            'linkedin' => $lawyer->linkedin_url,
            'instagram' => $lawyer->instagram_url,
          ]"
          class="team-list-card"
        />
      @empty
        <p>{{ __('ui.team_empty') }}</p>
      @endforelse
    </div>
  </section>
@endsection
