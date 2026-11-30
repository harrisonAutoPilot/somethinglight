<?php

use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\MealController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PeopleController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\SuggestController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::get('/suggest/{module}', SuggestController::class)->name('suggest');

Route::get('/meals', [MealController::class, 'index'])->name('meals.index');
Route::get('/meals/create', [MealController::class, 'create'])->name('meals.create');
Route::post('/meals', [MealController::class, 'store'])->name('meals.store');
Route::get('/meals/{meal}/edit', [MealController::class, 'edit'])->name('meals.edit');
Route::put('/meals/{meal}', [MealController::class, 'update'])->name('meals.update');
Route::delete('/meals/{meal}', [MealController::class, 'destroy'])->name('meals.destroy');

Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
Route::post('/inventory/{ingredient}/receive', [InventoryController::class, 'receive'])->name('inventory.receive');
Route::post('/inventory/{ingredient}/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');
Route::post('/inventory/{ingredient}/waste', [InventoryController::class, 'waste'])->name('inventory.waste');
Route::get('/kitchen', [InventoryController::class, 'kitchen'])->name('kitchen');

Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
Route::get('/schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
Route::get('/schedules/{schedule}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');

Route::get('/users', [PeopleController::class, 'users'])->name('users.index');
Route::get('/users/{user}', [PeopleController::class, 'showUser'])->name('users.show');
Route::get('/subscriptions', [PeopleController::class, 'subscriptions'])->name('subscriptions.index');
Route::get('/partners', [PeopleController::class, 'partners'])->name('partners.index');
Route::post('/partners/{user}/approve', [PeopleController::class, 'approve'])->name('partners.approve');
Route::post('/partners/{user}/reject', [PeopleController::class, 'reject'])->name('partners.reject');
Route::post('/partners/release', [PeopleController::class, 'releaseEarnings'])->name('partners.release');
Route::post('/partners/payout', [PeopleController::class, 'payout'])->name('partners.payout');

Route::get('/plans', [ContentController::class, 'plans'])->name('plans.index');
Route::put('/plans/{plan}', [ContentController::class, 'updatePlan'])->name('plans.update');
Route::get('/locations', [ContentController::class, 'locations'])->name('locations.index');
Route::post('/locations', [ContentController::class, 'storeLocation'])->name('locations.store');
Route::put('/locations/{location}', [ContentController::class, 'updateLocation'])->name('locations.update');
Route::get('/allergens', [ContentController::class, 'allergens'])->name('allergens.index');
Route::post('/allergens', [ContentController::class, 'storeAllergen'])->name('allergens.store');
Route::get('/discounts', [ContentController::class, 'discounts'])->name('discounts.index');
Route::post('/discounts', [ContentController::class, 'storeDiscount'])->name('discounts.store');
Route::post('/discounts/{discount}/toggle', [ContentController::class, 'toggleDiscount'])->name('discounts.toggle');
Route::get('/faqs', [ContentController::class, 'faqs'])->name('faqs.index');
Route::post('/faqs', [ContentController::class, 'storeFaq'])->name('faqs.store');
Route::delete('/faqs/{faq}', [ContentController::class, 'destroyFaq'])->name('faqs.destroy');
Route::get('/blog', [ContentController::class, 'blog'])->name('blog.index');
Route::get('/blog/create', [ContentController::class, 'createPost'])->name('blog.create');
Route::post('/blog', [ContentController::class, 'storePost'])->name('blog.store');
Route::get('/blog/{post}/edit', [ContentController::class, 'editPost'])->name('blog.edit');
Route::put('/blog/{post}', [ContentController::class, 'updatePost'])->name('blog.update');
Route::get('/settings', [ContentController::class, 'settings'])->name('settings.edit');
Route::put('/settings', [ContentController::class, 'saveSettings'])->name('settings.update');
