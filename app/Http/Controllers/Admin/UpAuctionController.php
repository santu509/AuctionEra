<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UpAuctionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $now = Carbon::now();

        $baseQuery = Product::where('start_time', '>', $now)
            ->where('status', 'ACTIVE');


        $totalUpcoming = (clone $baseQuery)->count();

        $startingToday = (clone $baseQuery)
            ->whereDate('start_time', $now->toDateString())
            ->count();

        $startingThisWeek = (clone $baseQuery)
            ->whereBetween('start_time', [$now, $now->copy()->addDays(7)])
            ->count();

        $products = (clone $baseQuery)
            ->with(['category', 'seller'])
            ->orderBy('start_time', 'asc')
            ->paginate(10);

        return view('admin.upauction', compact(
            'products',
            'totalUpcoming',
            'startingToday',
            'startingThisWeek'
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
