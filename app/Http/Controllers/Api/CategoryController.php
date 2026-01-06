<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $category = Category::query()->get();

        return response()->json([
            "data" => $category,
            "message" => "Get Category Successfully "
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            "name" => "required|string|max:225|min:3",
            "description" => "required|string|max:225|min:3",
            "status" => "required|boolean",
        ]);

        $category = Category::create($validate);

        return response()->json([
            "data" => $category,
            "message" => "Create Category Successfully"
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                "message" => "Category not found",
            ], 404);
        }
        return response()->json([
            "data" => $category,
            "message" => "Get one Category Successfully"
        ], 200);
    }
      
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                "message" => "Category not found",
            ], 404);
        }

        $validate = $request->validate([
            "name" => "required|string|max:225|min:3",
            "description" => "required|string|max:225|min:3",
            "status" => "required|boolean",
        ]);

        $category->update($validate);
        return response()->json([
            "data" => $category,
            "message" => "Update Category Successfully",
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                "message" => "Category not found",
            ], 404);
        }
        $category->delete();

        return response()->json([
            "data" => $category,
            "message" => "Update delete Successfully",
        ]);
    }
}
