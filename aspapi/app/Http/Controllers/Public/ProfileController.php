<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Advisor;
use App\Models\BoardPeriod;
use App\Models\Expert;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function visionMission()
    {
        return view('public.profile.vision-mission');
    }

    public function history()
    {
        return view('public.profile.history');
    }

    public function initiators()
    {
        return view('public.profile.initiators');
    }

    public function congress()
    {
        return view('public.profile.congress');
    }

    public function advisors()
    {
        $advisors = Advisor::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.profile.advisors', compact('advisors'));
    }

    public function experts()
    {
        $experts = Expert::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.profile.experts', compact('experts'));
    }

    /** Pengurus pusat per periode: /profil/pengurus?periode=2018-2022 (default: periode berjalan). */
    public function board(Request $request)
    {
        $periods = BoardPeriod::chronological()->get();

        if ($request->filled('periode')) {
            $selected = BoardPeriod::findBySlug($request->query('periode'));
            abort_unless($selected, 404);
        } else {
            $selected = BoardPeriod::current();
        }

        $boards = $selected
            ? $selected->boards()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->groupBy('position_category')
            : collect();

        return view('public.profile.board', compact('boards', 'periods', 'selected'));
    }
}
