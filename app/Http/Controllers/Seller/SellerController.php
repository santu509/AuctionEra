<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Admin\CategoryModel;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{



    public function index()
    {
        // 1. Check if user is logged in
        if (!Auth::check()) {
            return redirect('/')
                ->with('auth_error', 'You must be logged in to view auctions.');
        }

        // 2. Define $currentTime and $userId BEFORE using them in queries
        $currentTime = Carbon::now('Asia/Kolkata');
        $userId = Auth::id();

        // 3. Get all categories with per-category active product count
        $categories = CategoryModel::where('status', 1)
            ->withCount(['products' => function ($query) use ($currentTime) {
                $query->where('status', 'ACTIVE')
                    ->where('end_time', '>=', $currentTime);
            }])
            ->get();

        // 4. Retrieve live auctions
        $liveProducts = Product::where('seller_id', '!=', $userId)
            ->where('status', 'ACTIVE')
            ->where('start_time', '<=', $currentTime)
            ->where('end_time', '>=', $currentTime)
            ->orderBy('end_time', 'asc')
            ->get();

        // 5. Featured / Upcoming Auctions
        $featuredProducts = Product::where('seller_id', '!=', $userId)
            ->where('status', 'ACTIVE')
            ->where('start_time', '>', $currentTime)
            ->orderBy('start_time', 'asc')
            ->get();

        $highlightAuction = $liveProducts->first() ?? $featuredProducts->first();
        $isHighlightLive = $liveProducts->isNotEmpty();

        

        // 6. Return home page with categories and live products
        return view(
            'user.buyerseller.home',
            compact('categories', 'liveProducts', 'featuredProducts', 'highlightAuction', 'isHighlightLive')
        );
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
        // 1. Backend Validation (Double-checking on the server side)
        $request->validate([
            'title'          => 'required|string|max:255',
            'category_id'    => 'required|integer', // |exists:categories,id (Uncomment if you have a categories table)
            'condition'      => 'required|in:NEW,USED,REFURBISHED',
            'starting_price' => 'required|numeric|min:1',
            'reserve_price'  => 'nullable|numeric|min:0',
            'bid_increment'  => 'required|numeric|min:1',
            'description'    => 'required|string',
            'start_time'     => 'required|date|after_or_equal:today', // Start time cannot be in the past
            'end_time'       => [
                'required',
                'date',
                'after:start_time',
                function ($attribute, $value, $fail) use ($request) {
                    // 7 days maximum duration limit check (Using Carbon)
                    $start = Carbon::parse($request->start_time);
                    $end = Carbon::parse($value);

                    if ($start->diffInDays($end) > 7) {
                        $fail('The auction duration cannot exceed 7 days.');
                    }
                }
            ],
            'main_image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:5120', // Max 5MB
            'gallery_images'   => 'nullable|array|max:3', // Max 3 images
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048' // Each max 2MB
        ]);

        // 2. Main Image Upload
        $mainImagePath = null;
        if ($request->hasFile('main_image')) {
            $mainImagePath = $request->file('main_image')->store('uploads/profiles', 'public');
        }

        // 3. Separate Gallery Images (image_1, image_2, image_3)
        $image1 = null;
        $image2 = null;
        $image3 = null;

        if ($request->hasFile('gallery_images')) {
            $gallery = $request->file('gallery_images');

            // Saving to separate database columns based on the array index
            if (isset($gallery[0])) {
                $image1 = $gallery[0]->store('uploads/profiles', 'public');
            }
            if (isset($gallery[1])) {
                $image2 = $gallery[1]->store('uploads/profiles', 'public');
            }
            if (isset($gallery[2])) {
                $image3 = $gallery[2]->store('uploads/profiles', 'public');
            }
        }

        // 4. Save to Database
        Product::create([
            'seller_id'      => Auth::id(), // Default to 1 if user is not logged in (for testing)
            'category_id'    => $request->category_id,
            'title'          => $request->title,
            'description'    => $request->description,
            'condition'      => $request->condition,
            'starting_price' => $request->starting_price,
            'reserve_price'  => $request->reserve_price,
            'current_price'  => $request->starting_price, // Current price equals starting price initially
            'bid_increment'  => $request->bid_increment,
            'start_time'     => $request->start_time,
            'end_time'       => $request->end_time,
            'status'         => 'DRAFT', // Or 'DRAFT' depending on your flow

            // Save image paths
            'main_image'     => $mainImagePath,
            'image_1'        => $image1,
            'image_2'        => $image2,
            'image_3'        => $image3,
        ]);

        // 5. Redirect back with a success message
        return redirect()->back()->with('success', 'Auction Product published successfully!');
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
