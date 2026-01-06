<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function search(Request $request)
    {
        $query = $request->query("q");
        $product = Product::where("name", "like", "%" . $query . "%")->get();

        return response()->json([
            "Query" => $query,
            "data" => $product->load(["product_detail", "category"]),
            "message" => "Search product successfully"
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $category = $request->category; // ?category=xxxx

        $product = Product::query()
            ->when($category, function ($q) use ($category) {
                return $q->where('category_id', $category);
            })
            ->with(['productDetail', 'category'])
            ->get();

        return [
            "data" => $product,
            "message" => "Show Products Successfully"
        ];
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validate = $request->validate([
            "name" => "required|string|max:225|min:3",
            "description" => "required|string|max:225|min:3",
            "price" => "required|integer|min:0",
            "qty" => "required|integer|min:0",
            "discount" => "required|integer|min:0",
            "status" => "required|boolean",
            "category_id" => "required|string|exists:categories,_id",
            "image" => "nullable|file|max:2048",
        ]);
        // $validate["status"] = filter_var($request->status, FILTER_VALIDATE_BOOLEAN);

        $validate["status"] === "1" ? $validate["status"] = true : $validate["status"] = false;
        // // for local
        // if ($request->hasFile("image")) {
        //     $validate["image"] = $request->file("image")->store("products", "public");
        // }

        // for cloudinary
        if ($request->hasFile("image")) {
            $upload = Cloudinary::uploadApi()->upload(
                $validate["image"]->getRealPath(),
                ["folder" => config("cloudinary.upload_present", "e_com")]
            );
            $validate["image_url"] = $upload["secure_url"];
            $validate["image_public_id"] = $upload["public_id"];
        }

        $product = new Product();
        $product->fill($validate);
        $product->save();
        return [
            "data" => $product->load(["productDetail", "category"]),
            "message" => "Create product Successfully",
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $product = Product::find($id);

        if (!$product) {
            return [
                "message" => "Product not found",
            ];
        }
        return [
            "data" => $product->load(["productDetail", "category"]),
            "message" => "Get Product Successfully",
        ];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $product = Product::find($id);

        if (!$product) {
            return [
                "message" => "Product not found",
            ];
        }
        $validate = $request->validate([
            "name" => "required|string|max:225|min:3",
            "description" => "required|string|max:225|min:3",
            "price" => "required|integer|min:0",
            "qty" => "required|integer|min:0",
            "discount" => "required|integer|min:0",
            "status" => "required|boolean",
            "category_id" => "required|string|exists:categories,_id",
            "image" => "nullable|file|max:2048"
        ]);
        // $validate["status"] = filter_var($request->status, FILTER_VALIDATE_BOOLEAN);


        $validate["status"] === "1" ? $validate["status"] = true : $validate["status"] = false;

        // if ($request->hasFile("image")) {
        //     if ($product->image && Storage::disk("public")->exists($product->image)) {
        //         Storage::disk("public")->delete($product->image);
        //     }
        //     // create new image
        //     $validate["image"]  = $request->file("image")->store("products", "public");
        // }

        // Cloud
        if ($request->hasFile("image")) {
            if (!empty($product->image_public_id)) {
                Cloudinary::uploadApi()->destroy($product->image_public_id);
            }

            $upload = Cloudinary::uploadApi()->upload(
                $validate["image"]->getRealPath(),
                ["folder" => config("cloudinary.upload_present", "e_com")]
            );
            $validate["image_url"] = $upload["secure_url"];
            $validate["image_public_id"] = $upload["public_id"];
        }


        $product->fill($validate);
        $product->save();
        return [
            "data" => $product->load(["productDetail", "category"]),
            "message" => "Update product Successfully",
        ];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $product = Product::find($id);

        if (!$product) {
            return [
                "message" => "Delete Product successfully"
            ];
        }
        // if ($product->image && Storage::disk("public")->exists($product->image)) {
        //     Storage::disk("public")->delete($product->image);
        // }
        if (!empty($product->image_public_id)) {
            Cloudinary::uploadApi()->destroy($product->image_public_id);
        }

        $product->delete();
        return [
            "data" => $product,
            "message" => "Delete product Successfully",
        ];
    }
}
