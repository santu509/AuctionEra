<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\CategoryModel;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $totalCategories = CategoryModel::count();
        $activeCategories = CategoryModel::where('status', 1)->count();
        $inactiveCategories = CategoryModel::where('status', 0)->count();

        $query = CategoryModel::query();


        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        if ($request->has('search') && $request->search != '') {

            $query->where('name', 'like', '%' . $request->search . '%');
        }


        $categories = $query->latest()->paginate(5)->withQueryString();

        return view('admin.categories', compact('categories', 'totalCategories', 'activeCategories', 'inactiveCategories'));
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
        // 1. Validate the data (Now including the slug!)
        $validatedData = $request->validate([
            'name'       => 'required|string|max:255',
            'status'      => 'required|in:0,1',
            'description' => 'nullable|string|max:500',
        ]);

        // 2. Create the category
        CategoryModel::create($validatedData);

        // 3. Redirect back
        return redirect()->back()->with('success', 'Category saved successfully!');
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




    public function update(Request $request)
    {
        // 1. Validate the incoming data
        $request->validate([
            'id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:250',
            'status' => 'required|boolean',
        ]);

        // 2. Find the category
        $category = CategoryModel::findOrFail($request->id);

        // 3. Check if trying to disable (status = 0) while products exist
        if ($request->status == 0 && $category->products()->exists()) {
            return redirect()->back()->with('error', 'Cannot disable this category because it has products!');
        }

        // 4. Update the category
        $category->name = $request->name;
        $category->description = $request->description;
        $category->status = $request->status;
        $category->save();

        // 5. Redirect back with success message
        return redirect()->back()->with('success', 'Category updated successfully!');
    }






    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
