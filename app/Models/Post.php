<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use SoftDeletes;

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(fn (Post $post) => $post->updateSearchFields());
    }

    public static function normalizeSearchText(string $text): string
    {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/<[^>]*>/', ' ', $text);

        return Str::of($text)->ascii()->lower()->squish()->toString();
    }

    public function updateSearchFields(): void
    {
        $this->title_search = self::normalizeSearchText($this->title);
        $this->search_text = self::normalizeSearchText(implode(' ', [
            $this->title,
            $this->excerpt ?? '',
            $this->content ?? '',
        ]));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('lang', app()->getLocale())
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->where(function (Builder $query) {
                $query->whereHas('category', fn ($query) => $query->where('is_active', true))
                    ->orWhereHas('practiceArea', fn ($query) => $query->where('is_active', true)
                        ->whereHas('group', fn ($query) => $query->where('is_active', true)));
            });
    }

    public function scopeSearch(Builder $query, string $keyword): Builder
    {
        $keyword = self::normalizeSearchText($keyword);
        if ($keyword === '') {
            return $query->whereRaw('1 = 0');
        }

        $keyword = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $keyword);
        foreach (explode(' ', $keyword) as $word) {
            $query->whereRaw("search_text LIKE ? ESCAPE '!'", ['%'.$word.'%']);
        }

        return $query->orderByRaw("CASE WHEN title_search LIKE ? ESCAPE '!' THEN 0 ELSE 1 END", ['%'.$keyword.'%']);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'news_category_id');
    }

    public function practiceArea(): BelongsTo
    {
        return $this->belongsTo(PracticeArea::class);
    }
}
