<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Support\AppPlans;
use App\Support\OutletTypes;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $outlets = $user->outlets()->latest()->get();

        return view('dashboard.index', [
            'user' => $user,
            'outlets' => $outlets,
            'plan' => AppPlans::current($user),
            'types' => $types = OutletTypes::active(),
            'groups' => OutletTypes::groupedByApp($types),
            'typeCount' => $outlets->pluck('type')->unique()->count(),
        ]);
    }
}
