<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductDetail;
use Illuminate\Http\Request;

class ProductDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $productDetails = ProductDetail::all();

        return response()->json([
            "data" => $productDetails->load("product"),
            "message" => "Get Product Detail Successfully"
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validate = $request->validate([
            "color" => "required|string|max:225|min:3",
            "size" => "required|string|max:225",
            "made_in" => "required|string|max:225|min:3",
            "status" => "required|boolean",
            "product_id" => "required|string|exists:products,_id"

        ]);
        $productDetails = new ProductDetail();
        $productDetails->fill($validate);
        $productDetails->save();
        return [
            "data" => $productDetails,
            "message" => "Create product Details successfully",
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $productDetails = ProductDetail::find($id);
        if (!$productDetails) {
            return [
                "message" => "Product Detail not found",
            ];
        }
        return response()->json([
            "data" => $productDetails,
            "message" => "Get one Product Detail Successfully"
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $productDetails = ProductDetail::find($id);
        if (!$productDetails) {
            return [
                "message" => "Product Detail not found",
            ];
        }

        $validate = $request->validate([
            "color" => "required|string|max:225|min:3",
            "size" => "required|string|max:225",
            "made_in" => "required|string|max:225|min:3",
            "status" => "required|boolean",
            "product_id" => "required|string|exists:products,_id"
        ]);

        $productDetails->update($validate);
        return response()->json([
            "data" => $productDetails,
            "message" => "Uppdate ProductDetail Successfully"
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $productDetails = ProductDetail::find($id);

        if (!$productDetails) {
            return response()->json([
                "data" => null,
                "message" => "Product Detail not found"
            ], 404);
        }

        $productDetails->delete();

        return response()->json([
            "data" => $productDetails,
            "message" => "Delete Product Detail successfully"
        ]);
    }
}
