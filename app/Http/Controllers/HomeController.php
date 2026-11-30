<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Meal;
use App\Models\Schedule;
use App\Support\Catalog;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'packs' => Schedule::query()->where('is_public', true)->where('is_spotlight', true)->whereIn('goal', array_keys(Catalog::GOALS))->latest()->take(4)->get(),
            'meals' => Meal::query()->where('spotlight', true)->whereIn('meal_type', array_keys(Catalog::MEAL_TYPES))->take(4)->get(),
            'posts' => BlogPost::query()->whereNotNull('published_at')->latest('published_at')->take(3)->get(),
            'faqs' => Faq::query()->orderBy('sort')->take(6)->get(),
        ]);
    }
}
