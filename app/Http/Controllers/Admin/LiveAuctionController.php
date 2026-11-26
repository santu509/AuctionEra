<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LiveAuctionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $now = Carbon::now();

    // Only approved (ACTIVE) lots that have started and not yet ended
    $baseQuery = Product::where('status', 'ACTIVE')
        ->where('start_time', '<=', $now)
        ->where('end_time', '>', $now);

    // KPI Counts
    $totalLive = (clone $baseQuery)->count();

    $endingToday = (clone $baseQuery)
        ->whereDate('end_time', $now->toDateString())
        ->count();

    $endingSoon = (clone $baseQuery)
        ->whereBetween('end_time', [$now, $now->copy()->addHour()])
        ->count();

    // Order by soonest to end first
    $products = (clone $baseQuery)
        ->with(['category', 'seller'])
        ->orderBy('end_time', 'asc')
        ->paginate(10);

    return view('admin.liveauction', compact(
        'products',
        'totalLive',
        'endingToday',
        'endingSoon'
    ));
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
