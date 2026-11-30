<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use App\Models\PartnerEarning;
use App\Models\PartnerPayout;
use App\Models\Subscription;
use App\Models\User;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeopleController extends Controller
{
    public function users(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.users.index', [
            'search' => $search,
            'users' => User::query()
                ->with('location')
                ->when($search !== '', function ($query) use ($search) {
                    $like = Search::like($search);
                    $query->where(fn ($inner) => $inner->where('name', 'like', $like)->orWhere('email', 'like', $like));
                })
                ->latest()
                ->paginate(25)
                ->withQueryString(),
        ]);
    }

    public function showUser(User $user): View
    {
        $user->load('orders', 'subscriptions.plan', 'allergies', 'location');

        return view('admin.users.show', compact('user'));
    }

    public function subscriptions(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.subscriptions.index', [
            'search' => $search,
            'subscriptions' => Subscription::query()
                ->with('user', 'plan')
                ->when($search !== '', function ($query) use ($search) {
                    $like = Search::like($search);
                    $query->where(function ($inner) use ($like) {
                        $inner->whereHas('user', fn ($user) => $user->where('name', 'like', $like)->orWhere('email', 'like', $like))
                            ->orWhereHas('plan', fn ($plan) => $plan->where('name', 'like', $like));
                    });
                })
                ->latest()
                ->paginate(25)
                ->withQueryString(),
        ]);
    }

    public function partners(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.partners.index', [
            'search' => $search,
            'partners' => User::query()
                ->where('role', 'partner')
                ->when($search !== '', function ($query) use ($search) {
                    $like = Search::like($search);
                    $query->where(fn ($inner) => $inner->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('referral_code', 'like', $like));
                })
                ->latest()
                ->get(),
            'earnings' => PartnerEarning::query()->with('partner', 'order')->latest()->take(20)->get(),
        ]);
    }

    public function approve(User $user): RedirectResponse
    {
        abort_unless($user->role === 'partner', 404);
        $user->update(['partner_status' => 'approved']);
        Discount::query()->firstOrCreate(
            ['code' => $user->referral_code],
            ['type' => 'percent', 'value' => 10, 'user_id' => $user->id, 'active' => true],
        );

        return back()->with('status', $user->name.' is approved. Their code is '.$user->referral_code.'.');
    }

    public function reject(User $user): RedirectResponse
    {
        abort_unless($user->role === 'partner', 404);
        $user->update(['partner_status' => 'rejected']);

        return back()->with('status', 'Application rejected.');
    }

    public function releaseEarnings(): RedirectResponse
    {
        $count = PartnerEarning::query()
            ->where('status', 'pending')
            ->whereDate('available_on', '<=', today())
            ->update(['status' => 'available']);

        return back()->with('status', $count.' earning(s) moved to available.');
    }

    public function payout(Request $request): RedirectResponse
    {
        $available = PartnerEarning::query()->where('status', 'available')->get()->groupBy('partner_id');
        $paid = 0;
        foreach ($available as $partnerId => $rows) {
            $amount = $rows->sum('amount');
            PartnerPayout::query()->create([
                'partner_id' => $partnerId,
                'amount' => $amount,
                'paid_on' => today(),
                'note' => 'Friday payout',
            ]);
            PartnerEarning::query()->whereIn('id', $rows->pluck('id'))->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
            $paid++;
        }

        return back()->with('status', 'Paid '.$paid.' partner(s).');
    }
}
