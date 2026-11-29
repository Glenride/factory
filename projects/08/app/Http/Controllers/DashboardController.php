<?php

namespace App\Http\Controllers;

use App\Models\Bruise;
use App\Models\Review;
use App\Models\Sprint;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController
{
    /*
     * Signed-in home: saved bruises, the latest path, sprint status and
     * review status, with buttons into intake, billing and settings.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'user' => $user,
            'bruises' => Bruise::query()
                ->where('user_id', $user->id)
                ->orderBy('id', 'desc')
                ->get(),
            'sprint' => Sprint::query()
                ->where('user_id', $user->id)
                ->orderBy('id', 'desc')
                ->first(),
            'review' => Review::query()
                ->where('user_id', $user->id)
                ->orderBy('id', 'desc')
                ->first(),
        ]);
    }
}
