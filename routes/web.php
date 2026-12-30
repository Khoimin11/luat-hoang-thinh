<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PracticeAreaController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\LawyerController;
use App\Http\Controllers\SearchController;
use App\Http\Middleware\SetLanguage;

$pages = function (array $paths) {
    // Trang chủ
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get($paths['search'], [SearchController::class, 'index'])->name('search');

    // Trang giới thiệu
    Route::get($paths['about'], [AboutController::class, 'index'])->name('about');

    // Lĩnh vực hoạt động
    Route::get($paths['practice-areas'], [PracticeAreaController::class, 'index'])->name('practice-areas');
    Route::get($paths['practice-areas'].'/{slug}', [PracticeAreaController::class, 'show'])->name('practice-areas.show');

    // Kiến thức pháp lý và bài viết
    Route::get($paths['news'], [NewsController::class, 'show'])->name('news');
    Route::get($paths['news'].'/{slug}', [NewsController::class, 'show'])->name('news.category');

    Route::get($paths['posts'].'/{slug}', [PostController::class, 'show'])->name('post-detail');

    // Đội ngũ luật sư
    Route::get($paths['team'], [LawyerController::class, 'index'])->name('team');

    // Liên hệ
    Route::view($paths['contact'], 'pages.contact')->name('contact');
};

$viPaths = [
    'search' => '/tim-kiem',
    'about' => '/gioi-thieu',
    'practice-areas' => '/linh-vuc-hoat-dong',
    'news' => '/kien-thuc-phap-ly',
    'posts' => '/bai-viet',
    'team' => '/doi-ngu-luat-su',
    'contact' => '/lien-he',
];

$enPaths = [
    'search' => '/search',
    'about' => '/about-us',
    'practice-areas' => '/practice-areas',
    'news' => '/legal-insights',
    'posts' => '/posts',
    'team' => '/lawyers',
    'contact' => '/contact',
];

Route::middleware(SetLanguage::class)->group(function () use ($pages, $viPaths, $enPaths) {
    $pages($viPaths);
    Route::prefix('en')->name('en.')->group(fn () => $pages($enPaths));
});
