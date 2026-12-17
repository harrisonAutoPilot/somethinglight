<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PackController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PlanBuilderController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/suggest', [MenuController::class, 'suggest'])->name('menu.suggest');
Route::get('/menu/{meal}', [MenuController::class, 'show'])->name('menu.show');
Route::post('/menu/{meal}/add', [MenuController::class, 'add'])->name('menu.add');

Route::get('/quiz', [QuizController::class, 'create'])->name('quiz.create');
Route::post('/quiz', [QuizController::class, 'store'])->name('quiz.store');
Route::get('/quiz/{quiz}/pdf', [QuizController::class, 'pdf'])->name('quiz.pdf');
Route::get('/quiz/{quiz}/menu', [QuizController::class, 'menu'])->name('quiz.menu');
Route::get('/quiz/{quiz}', [QuizController::class, 'show'])->name('quiz.show');

Route::get('/packs/suggest', [PackController::class, 'suggest'])->name('packs.suggest');
Route::get('/packs', [PackController::class, 'index'])->name('packs.index');
Route::get('/packs/{schedule:slug}', [PackController::class, 'show'])->name('packs.show');
Route::post('/packs/{schedule:slug}/use', [PackController::class, 'use'])->name('packs.use');

Route::get('/build', [PlanBuilderController::class, 'index'])->name('build.index');
Route::post('/build/goal', [PlanBuilderController::class, 'goal'])->name('build.goal');
Route::post('/build/{day}/toggle', [PlanBuilderController::class, 'toggle'])->name('build.toggle');
Route::post('/build/{day}/clear', [PlanBuilderController::class, 'clear'])->name('build.clear');
Route::get('/build/{day}/{type}', [PlanBuilderController::class, 'pick'])->name('build.pick');
Route::post('/build/{day}/{type}', [PlanBuilderController::class, 'set'])->name('build.set');

Route::get('/plans', [CheckoutController::class, 'plans'])->name('plans.index');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/goal', [CartController::class, 'goal'])->name('cart.goal');
Route::post('/cart/{key}', [CartController::class, 'update'])->name('cart.update');

Route::get('/blog/suggest', [BlogController::class, 'suggest'])->name('blog.suggest');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/faqs/suggest', [PageController::class, 'suggestFaq'])->name('faq.suggest');
Route::get('/faqs', [PageController::class, 'faq'])->name('faq');
Route::get('/about/{page}', [PageController::class, 'about'])->name('about.show');
Route::get('/partners', [PageController::class, 'partners'])->name('partners');
Route::get('/professionals', [PageController::class, 'professionals'])->name('professionals');
Route::post('/partners/apply', [PageController::class, 'applyPartner'])->name('partners.apply');
Route::get('/legal/{page}', [PageController::class, 'legal'])->name('legal');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgot'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'home'])->name('account.home');
    Route::get('/account/allergens', [AccountController::class, 'allergens'])->name('account.allergens');
    Route::post('/account/allergens', [AccountController::class, 'saveAllergens'])->name('account.allergens.save');
    Route::post('/account/allergens/none', [AccountController::class, 'skipAllergens'])->name('account.allergens.skip');
    Route::get('/account/plan', [AccountController::class, 'plan'])->name('account.plan');
    Route::post('/account/plan/pause', [AccountController::class, 'pause'])->name('account.plan.pause');
    Route::post('/account/plan/resume', [AccountController::class, 'resume'])->name('account.plan.resume');
    Route::get('/account/orders/suggest', [AccountController::class, 'suggestOrders'])->name('account.orders.suggest');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{order}', [AccountController::class, 'order'])->name('account.orders.show');
    Route::get('/account/blacklist', [AccountController::class, 'blacklist'])->name('account.blacklist');
    Route::post('/account/blacklist', [AccountController::class, 'saveBlacklist']);
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::post('/account/profile', [AccountController::class, 'saveProfile']);

    Route::post('/checkout/start', [CheckoutController::class, 'start'])->name('checkout.start');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    require __DIR__.'/admin.php';
});
