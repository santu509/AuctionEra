<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Admin\CategoryModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class categoryController extends Controller
{


    public function browseCategories($id = null)
    {
        // 1. Check if user is logged in
        if (!Auth::check()) {
            return redirect('/')
                ->with('auth_error', 'You must be logged in to view categories.');
        }

        $currentTime = Carbon::now('Asia/Kolkata');

        // 2. Get all active categories along with their products & product count
        $categories = CategoryModel::where('status', 1)
            ->withCount('products')
            ->with(['products' => function ($query) {
                $query->orderBy('end_time', 'desc');
            }])
            ->get();

        // 3. Total products count across all categories
        $totalProducts = $categories->sum('products_count');

        // 4. Selected category ID (if clicked from a specific category card)
        $selectedCategoryId = $id;

        return view(
            'user.buyerseller.category',
            compact('categories', 'totalProducts', 'currentTime', 'selectedCategoryId')
        );
    }



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
