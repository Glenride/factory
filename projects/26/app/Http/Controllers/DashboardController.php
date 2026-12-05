<?php

namespace App\Http\Controllers;

use App\Models\EmailCapture;
use App\Models\Page;
use App\Models\PageContact;
use App\Models\PageView;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Signed-in home: the user's pages, the plan that unlocked the paid
     * features, and the 14-day proof numbers the PRD measures.
     */
    public function index(): View
    {
        $user = Auth::user();
        $since = now()->subDays(14);

        $pages = Page::where('user_id', $user->id)->latest('id')->get()->map(function (Page $page) use ($since) {
            return [
                'page' => $page,
                'views' => PageView::where('page_id', $page->id)
                    ->where('viewed_at', '>=', $since)
                    ->count(),
                'contacts' => PageContact::where('page_id', $page->id)
                    ->where('created_at', '>=', $since)
                    ->count(),
            ];
        });

        return view('dashboard', [
            'user' => $user,
            'pages' => $pages,
            'plan' => $user->planName(),
            'captures' => EmailCapture::latest('id')->limit(25)->get(),
        ]);
    }
}
