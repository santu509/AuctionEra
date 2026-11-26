<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display all seller-submitted products for admin approval.
     */
    public function index()
    {
        // Auto-reject DRAFT products whose end_time has already passed
        Product::where('status', 'DRAFT')
            ->where('end_time', '<=', now())
            ->update(['status' => 'CANCELLED']);

        // 4 KPI Card Counts
        $totalProducts    = Product::count();
        $pendingProducts  = Product::where('status', 'DRAFT')->count();
        $activeProducts   = Product::where('status', 'ACTIVE')->count();
        $rejectedProducts = Product::where('status', 'CANCELLED')->count();

        // Paginated Products (10 per page)
        $products = Product::with(['seller', 'category'])
            ->orderByRaw("FIELD(status, 'DRAFT', 'ACTIVE', 'CANCELLED', 'SOLD', 'UNSOLD')")
            ->latest()
            ->paginate(5);

        return view('admin.product', compact(
            'products',
            'totalProducts',
            'pendingProducts',
            'activeProducts',
            'rejectedProducts'
        ));
    }

    /**
     * Approve a product (Set status to ACTIVE).
     */
    public function approve(string $id)
    {
        $product = Product::findOrFail($id);

        // If end_time already passed, auto-reject instead of approving
        if (now()->gte($product->end_time)) {
            $product->update(['status' => 'CANCELLED']);
            return back()->with('error', 'Auction end time has already passed! Product was automatically rejected.');
        }

        if ($product->isLocked()) {
            return back()->with('error', 'Action denied! This auction has already started or ended.');
        }

        $product->update([
            'status' => 'ACTIVE',
        ]);

        return back()->with('success', 'Product approved! It is now ACTIVE and will go live at its scheduled time.');
    }

    /**
     * Reject a product (Set status to CANCELLED).
     */
    public function reject(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->isLocked()) {
            return back()->with('error', 'Action denied! You cannot reject or cancel an auction after it has started.');
        }

        $product->update([
            'status' => 'CANCELLED',
        ]);

        return back()->with('success', 'Product has been rejected and cancelled.');
    }
}