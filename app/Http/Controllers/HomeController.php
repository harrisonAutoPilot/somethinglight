<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Meal;
use App\Models\Schedule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'packs' => Schedule::query()->where('is_public', true)->where('is_spotlight', true)->latest()->take(4)->get(),
            'meals' => Meal::query()->where('spotlight', true)->take(4)->get(),
            'posts' => BlogPost::query()->whereNotNull('published_at')->latest('published_at')->take(3)->get(),
            'faqs' => Faq::query()->orderBy('sort')->take(6)->get(),
        ]);
    }
}
