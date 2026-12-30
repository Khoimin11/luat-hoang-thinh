<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim($request->string('q')->toString());
        $posts = Post::published()->latest('published_at')->orderByDesc('id')
            ->paginate(6)->withQueryString();

        return view('pages.search', compact('keyword', 'posts'));
    }
}
