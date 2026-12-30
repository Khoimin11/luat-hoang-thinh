<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\NewsCategory;
use App\Models\PracticeArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $validation = Validator::make($request->only('q'), ['q' => 'nullable|string|max:100'], [
            'q.max' => __('ui.search_too_long'),
            'q.string' => __('ui.search_enter_keyword'),
        ]);
        $searchError = $validation->errors()->first('q');
        $keyword = $searchError ? '' : trim($request->string('q')->toString());
        $hasKeyword = Post::normalizeSearchText($keyword) !== '';
        $scope = in_array($request->query('muc'), ['linh-vuc', 'kien-thuc'], true) ? $request->query('muc') : null;

        $query = Post::published()->search($keyword);
        if ($scope) {
            $query->whereNotNull($scope === 'linh-vuc' ? 'practice_area_id' : 'news_category_id');
        }
        $posts = $query->latest('published_at')->orderByDesc('id')->paginate(9)
            ->appends(['q' => $keyword, 'muc' => $scope]);

        $practiceAreas = PracticeArea::where('lang', app()->getLocale())->where('is_active', true)
            ->whereHas('group', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')->orderBy('id')->get();
        $newsCategories = NewsCategory::where('lang', app()->getLocale())->where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->get();

        return view('pages.search', compact(
            'keyword', 'hasKeyword', 'searchError', 'scope', 'posts', 'practiceAreas', 'newsCategories'
        ));
    }
}
