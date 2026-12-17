<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\User;
use App\Support\Search;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PageController extends Controller
{
    public function faq(Request $request): View
    {
        $search = Search::term($request);
        $faqs = Faq::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = Search::like($search);
                $query->where(fn ($inner) => $inner->where('question', 'like', $like)->orWhere('answer', 'like', $like));
            })
            ->orderBy('category')
            ->orderBy('sort')
            ->get()
            ->groupBy('category');

        return view('pages.faq', compact('faqs', 'search'));
    }

    public function suggestFaq(Request $request): JsonResponse
    {
        $search = Search::term($request);
        if ($search === '') {
            return response()->json([]);
        }
        $like = Search::like($search);
        $faqs = Faq::query()
            ->where(fn ($query) => $query->where('question', 'like', $like)->orWhere('answer', 'like', $like))
            ->orderBy('question')
            ->limit(8)
            ->get()
            ->map(fn (Faq $faq) => [
                'name' => $faq->question,
                'detail' => $faq->category,
                'aside' => '',
                'url' => route('faq', ['q' => $faq->question]).'#faq-'.$faq->id,
            ]);

        return response()->json($faqs);
    }

    public function about(string $page): View
    {
        $pages = [
            'why' => [
                'Why "Something Light?"',
                'Something Light is the smaller plate. Something Just Right is the steady one. Same recipe, two sizes, and the number is already counted. The name is the portion, not a lecture.',
            ],
            'founder' => [
                'About the Founder',
                'The kitchen is in Abuja. The idea is one recipe, plated two ways, so you can eat without doing the counting yourself.',
            ],
            'subscription' => [
                'I Don\'t Like Stress Subscription',
                'A week of plates, already chosen. Weekday food is decided before Monday, and you can pause before 10:00 PM the night before if the week changes. Delivery runs across Abuja, and pickup is free.',
            ],
        ];
        abort_unless(isset($pages[$page]), 404);

        return view('pages.legal', ['title' => $pages[$page][0], 'body' => $pages[$page][1]]);
    }

    public function partners(): View
    {
        return view('pages.partners');
    }

    public function professionals(): View
    {
        return view('pages.professionals');
    }

    public function legal(string $page): View
    {
        $pages = [
            'terms' => ['Terms', 'Orders are a contract for prepared meals. Portions follow the goal you choose. Delivery windows are estimates, and weekend plates leave on Friday.'],
            'privacy' => ['Privacy', 'We keep your account, body quiz, address, and order history so we can cook and deliver. We do not sell that information. Payment card numbers are not stored; the demo checkout only records a reference.'],
            'cookies' => ['Cookies', 'The site uses a session cookie to keep you signed in and to remember your cart and week builder. That is the cookie required for the shop to work.'],
            'refunds' => ['Refunds', 'If a meal arrives damaged or far from what was ordered, tell us the same day and we will replace it or refund that plate. Subscription pauses must be in before 10:00 PM the day before delivery. Partner commissions wait seven days so refunds can be reversed.'],
        ];
        abort_unless(isset($pages[$page]), 404);

        return view('pages.legal', ['title' => $pages[$page][0], 'body' => $pages[$page][1]]);
    }

    public function applyPartner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'partner_type' => 'required|in:creator,professional',
            'phone' => 'nullable|string|max:30',
            'bank_name' => 'nullable|string|max:80',
            'bank_account' => 'nullable|string|max:30',
        ]);
        $user = User::query()->create([
            ...collect($data)->except('password_confirmation')->all(),
            'role' => 'partner',
            'partner_status' => 'pending',
        ]);
        Auth::login($user);

        return redirect()->route('account.home')->with('status', 'Application received. The office will review it and send your code once you are approved.');
    }
}
