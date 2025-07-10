<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $stats = [
            'total_brands' => Brand::count(),
            'active_brands' => Brand::where('is_active', true)->count(),
            'inactive_brands' => Brand::where('is_active', false)->count(),
            'total_users' => User::count(),
        ];

        $recent_brands = Brand::latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'recent_brands'));
    }
}
