<?php

namespace App\Http\Controllers;

use App\Models\EmailCapture;
use App\Models\Page;
use App\Models\PageContact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Owner back end: every draft, capture, tweak, and contact in one place.
 * Admin only (is_admin), 404 for everyone else.
 */
class AdminController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->is_admin, 404);

        return view('admin.index', [
            'pages' => Page::with('owner')->latest('id')->limit(100)->get(),
            'captures' => EmailCapture::latest('id')->limit(100)->get(),
            'tweaks' => DB::table('am_page_tweaks')->orderByDesc('id')->limit(50)->get(),
            'contacts' => PageContact::latest('id')->limit(50)->get(),
            'users' => User::latest('id')->limit(50)->get(),
        ]);
    }
}
