<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $query = Brand::active();

        // Handle search on multiple fields
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%')
                  ->orWhere('country', 'like', '%' . $searchTerm . '%')
                  ->orWhere('impact', 'like', '%' . $searchTerm . '%');
            });
        }

        // Get all brands ordered by impact level (high impact first) then name
        $brands = $query->orderByRaw("
                CASE impact 
                    WHEN 'very high' THEN 1 
                    WHEN 'high' THEN 2 
                    WHEN 'medium' THEN 3 
                    WHEN 'low' THEN 4 
                    ELSE 5 
                END
            ")
            ->orderBy('name')
            ->get();

        return view('brands.index', compact('brands'));
    }

    public function show(Brand $brand)
    {
        return view('brands.show', compact('brand'));
    }
}
