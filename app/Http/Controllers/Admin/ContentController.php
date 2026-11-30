<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Allergen;
use App\Models\BlogPost;
use App\Models\Discount;
use App\Models\Faq;
use App\Models\Location;
use App\Models\Plan;
use App\Models\SiteSetting;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function plans(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.plans.index', [
            'search' => $search,
            'plans' => Plan::query()
                ->when($search !== '', fn ($query) => $query->where('name', 'like', Search::like($search)))
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function updatePlan(Request $request, Plan $plan): RedirectResponse
    {
        $data = $request->validate([
            'description' => 'nullable|string',
            'active' => 'nullable|boolean',
            'prices' => 'required|array',
        ]);
        $plan->update([
            'description' => $data['description'] ?? $plan->description,
            'active' => $request->boolean('active'),
            'prices' => array_merge($plan->prices ?? [], $data['prices']),
        ]);

        return back()->with('status', $plan->name.' prices saved.');
    }

    public function locations(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.locations.index', [
            'search' => $search,
            'locations' => Location::query()
                ->when($search !== '', fn ($query) => $query->where('name', 'like', Search::like($search)))
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function storeLocation(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'delivery_price' => 'required|numeric|min:0',
        ]);
        Location::query()->create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'delivery_price' => $data['delivery_price'],
            'active' => true,
        ]);

        return back()->with('status', 'Area added.');
    }

    public function updateLocation(Request $request, Location $location): RedirectResponse
    {
        $data = $request->validate(['delivery_price' => 'required|numeric|min:0']);
        $location->update([
            'delivery_price' => $data['delivery_price'],
            'active' => $request->boolean('active'),
        ]);

        return back()->with('status', $location->name.' updated.');
    }

    public function allergens(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.allergens.index', [
            'search' => $search,
            'allergens' => Allergen::query()
                ->when($search !== '', function ($query) use ($search) {
                    $like = Search::like($search);
                    $query->where(fn ($inner) => $inner->where('name', 'like', $like)->orWhere('description', 'like', $like));
                })
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function storeAllergen(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'description' => 'nullable|string|max:300',
        ]);
        Allergen::query()->create($data);

        return back()->with('status', 'Allergen added.');
    }

    public function discounts(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.discounts.index', [
            'search' => $search,
            'discounts' => Discount::query()
                ->with('partner')
                ->when($search !== '', fn ($query) => $query->where('code', 'like', Search::like($search)))
                ->latest()
                ->get(),
        ]);
    }

    public function storeDiscount(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:40|unique:discounts,code',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
        ]);
        Discount::query()->create([
            ...$data,
            'code' => strtoupper($data['code']),
            'active' => true,
        ]);

        return back()->with('status', 'Discount created.');
    }

    public function toggleDiscount(Discount $discount): RedirectResponse
    {
        $discount->update(['active' => ! $discount->active]);

        return back();
    }

    public function faqs(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.faqs.index', [
            'search' => $search,
            'faqs' => Faq::query()
                ->when($search !== '', function ($query) use ($search) {
                    $like = Search::like($search);
                    $query->where(fn ($inner) => $inner->where('question', 'like', $like)->orWhere('answer', 'like', $like));
                })
                ->orderBy('category')
                ->orderBy('sort')
                ->get(),
            'categories' => [
                'Plans & calories', 'Delivery', 'Subscriptions', 'Pricing & payment',
                'Goals', 'Storage & quality', 'Health', 'Help',
            ],
        ]);
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => 'required|string|max:80',
            'question' => 'required|string|max:200',
            'answer' => 'required|string',
        ]);
        Faq::query()->create($data + ['sort' => (Faq::query()->max('sort') ?? 0) + 1]);

        return back()->with('status', 'FAQ added.');
    }

    public function destroyFaq(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return back()->with('status', 'FAQ removed.');
    }

    public function blog(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.blog.index', [
            'search' => $search,
            'posts' => BlogPost::query()
                ->when($search !== '', function ($query) use ($search) {
                    $like = Search::like($search);
                    $query->where(fn ($inner) => $inner->where('title', 'like', $like)->orWhere('excerpt', 'like', $like));
                })
                ->latest()
                ->get(),
        ]);
    }

    public function createPost(): View
    {
        return view('admin.blog.form', ['post' => new BlogPost(['category' => 'kitchen'])]);
    }

    public function storePost(Request $request): RedirectResponse
    {
        $post = BlogPost::query()->create($this->postData($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('admin.blog.edit', $post)->with('status', 'Post saved.');
    }

    public function editPost(BlogPost $post): View
    {
        return view('admin.blog.form', compact('post'));
    }

    public function updatePost(Request $request, BlogPost $post): RedirectResponse
    {
        $post->update($this->postData($request, $post));

        return back()->with('status', 'Post updated.');
    }

    public function settings(): View
    {
        return view('admin.settings.edit', [
            'banner' => SiteSetting::get('banner', ''),
            'sameDayOpen' => SiteSetting::bool('same_day_open'),
        ]);
    }

    public function saveSettings(Request $request): RedirectResponse
    {
        $data = $request->validate(['banner' => 'required|string|max:240']);
        SiteSetting::put('banner', $data['banner']);
        SiteSetting::put('same_day_open', $request->boolean('same_day_open') ? '1' : '0');

        return back()->with('status', 'Shop settings saved.');
    }

    private function postData(Request $request, ?BlogPost $post = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'category' => 'required|string|max:40',
            'excerpt' => 'required|string|max:400',
            'body' => 'required|string',
        ]);
        $slug = Str::slug($data['title']);
        $base = $slug;
        $i = 2;
        while (BlogPost::query()->where('slug', $slug)->when($post, fn ($q) => $q->whereKeyNot($post->id))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return [
            ...$data,
            'slug' => $slug,
            'featured' => $request->boolean('featured'),
            'published_at' => $request->boolean('published') ? ($post?->published_at ?? now()) : null,
        ];
    }
}
