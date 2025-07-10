<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BrandManagementController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Brand::query();

        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('country', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('impact') && $request->impact) {
            $query->where('impact', $request->impact);
        }

        $brands = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.brands.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brands.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'impact' => 'required|string|in:منخفض,متوسط,عالي,عالي جداً',
            'country' => 'required|string|max:255',
        ]);

        // Handle image upload with original filename
        $image = $request->file('image');
        $filename = $image->getClientOriginalName();
        $imagePath = $image->storeAs('images/brands', $filename, 'public');

        Brand::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image_url' => $imagePath,
            'impact' => $request->impact,
            'country' => $request->country,
            'is_active' => true,
        ]);

        return redirect()->route('admin.brands.index')
            ->with('success', 'تم إضافة الشركة بنجاح!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        return view('admin.brands.show', compact('brand'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'impact' => 'required|string|in:منخفض,متوسط,عالي,عالي جداً',
            'country' => 'required|string|max:255',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'impact' => $request->impact,
            'country' => $request->country,
        ];

        // Handle image upload if a new image is provided
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($brand->image_url) {
                Storage::disk('public')->delete($brand->image_url);
            }

            // Store new image with original filename
            $image = $request->file('image');
            $filename = $image->getClientOriginalName();
            $imagePath = $image->storeAs('images/brands', $filename, 'public');
            $data['image_url'] = $imagePath;
        }

        $brand->update($data);

        return redirect()->route('admin.brands.index')
            ->with('success', 'تم تحديث الشركة بنجاح!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        // Delete the brand's image if it exists
        if ($brand->image_url) {
            Storage::disk('public')->delete($brand->image_url);
        }

        $brand->delete();

        return redirect()->route('admin.brands.index')
            ->with('success', 'تم حذف الشركة بنجاح!');
    }
}
