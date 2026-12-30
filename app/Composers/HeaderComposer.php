<?php

namespace App\Composers;

use App\Models\NewsCategory;
use App\Models\Post;
use App\Models\PracticeArea;
use App\Models\PracticeAreaGroup;
use Illuminate\View\View;

class HeaderComposer
{
    public function compose(View $view): void
    {
        $menuGroups = PracticeAreaGroup::where('lang', app()->getLocale())->where('is_active', true)
            ->whereHas('areas', fn ($query) => $query->where('is_active', true))
            ->with(['areas' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')->orderBy('id')->get();

        $menuCategories = NewsCategory::where('lang', app()->getLocale())->where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->get();

        $routeName = str_replace('en.', '', request()->route()->getName());
        $languageUrls = [];

        foreach (['vi', 'en'] as $lang) {
            $targetRoute = ($lang === 'en' ? 'en.' : '').$routeName;
            $parameters = $routeName === 'search' ? request()->only('q') : request()->route()->parameters();

            if ($lang !== app()->getLocale() && isset($parameters['slug'])) {
                $model = match ($routeName) {
                    'practice-areas.show' => PracticeArea::class,
                    'news.category' => NewsCategory::class,
                    'post-detail' => Post::class,
                };
                $current = $model::where('lang', app()->getLocale())->where('slug', $parameters['slug'])->first();
                $translated = $model::where('lang', $lang)->where('translation_key', $current->translation_key)
                    ->when($routeName === 'post-detail', fn ($query) => $query->where('status', 'published')->where('published_at', '<=', now()))
                    ->when($routeName !== 'post-detail', fn ($query) => $query->where('is_active', true))
                    ->first();

                if ($translated) {
                    $parameters['slug'] = $translated->slug;
                } else {
                    $targetRoute = ($lang === 'en' ? 'en.' : '').(
                        $routeName === 'practice-areas.show' || ($routeName === 'post-detail' && $current->practice_area_id)
                            ? 'practice-areas'
                            : 'news'
                    );
                    $parameters = [];
                }
            }

            $languageUrls[$lang] = route($targetRoute, $parameters);
        }

        $view->with(compact('menuGroups', 'menuCategories', 'languageUrls'));
    }
}
