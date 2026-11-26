<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\CustomerModel;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CustomerModel::query();
        $TotalCustomers = CustomerModel::count();
        $ActiveCustomers = CustomerModel::where('status', 1)->count();
        $InActiveCustomers = CustomerModel::where('status', 0)->count();
        $TotalSellers = CustomerModel::where('role', 'seller')->count();
        $roles = CustomerModel::select('role')->whereNotNull('role')->distinct()->pluck('role');
        $roles = ['buyer', 'seller'];



        $statuses = CustomerModel::select('status')->whereNotNull('status')->distinct()->pluck('status');

        // Role filter
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        // Status filter
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Name, Email, Phone search filter
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }


        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.usermanage', compact('customers', 'roles', 'statuses', 'ActiveCustomers', 'InActiveCustomers', 'TotalCustomers','TotalSellers'));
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



    public function disableCustomer($id)
    {
        $customer = CustomerModel::find($id);

        if ($customer) {

            if ($customer->status == 1) {
                $customer->status = 0;
                $message = 'Customer has been marked as inactive successfully.';
            } else {
                $customer->status = 1;
                $message = 'Customer has been activated successfully.';
            }

            $customer->save();

            return back()->with('success', $message);
        }

        return back()->with('error', 'Customer not found.');
    }
}
