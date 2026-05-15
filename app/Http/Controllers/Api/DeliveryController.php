<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{

    public function search(Request $request)
    {
        $query = $request->query("q");
        $delivery = Delivery::where("email", "li    ke", "%" . $query . "%")->get();

        return response()->json([
            "Query" => $query,
            "data" => $delivery->load("order"),
            "message" => "Search product successfully"
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $delivery = Delivery::with('order')->get();

        return response()->json([
            "data" => $delivery->load("order"),
            "message" => "Get Delivery Successfully"
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validate = $request->validate([
            "email" => "required|email",
            "phone" => "required|string|max:20",
            "first_name" => "required|string|max:50",
            "last_name" => "required|string|max:50",
            "address" => "required|string|max:255",
            "province" => "required|string|max:100",
            "country" => "required|string|max:100",
            "status" => "required|boolean",
            "order_id" => "required|string|exists:orders,_id"
        ]);
        $delivery = new Delivery();
        $delivery->fill($validate);
        $delivery->save();
        return [
            "data" => $delivery->load("order"),
            "message" => "Create delivery Successfully",
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $delivery = Delivery::find($id);

        if (!$delivery) {
            return [
                "message" => "Delivery not found"
            ];
        }
        return [
            "data" => $delivery->load("order"),
            "message" => "Get One Delivery Successfully"
        ];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        //
        $delivery = Delivery::find($id);

        if (!$delivery) {
            return [
                "message" => "Delivery not found"
            ];
        }
        $validate = $request->validate([
            "email" => "required|email",
            "phone" => "required|string|max:20",
            "first_name" => "required|string|max:50",
            "last_name" => "required|string|max:50",
            "address" => "required|string|max:255",
            "province" => "required|string|max:100",
            "country" => "required|string|max:100",
            "status" => "boolean",
            "order_id" => "required|string|exists:orders,_id"
        ]);

        $delivery->update($validate);

        return [
            "data" => $delivery->load("order"),
            "message" => "Update delivery Successfully",
        ];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $delivery = Delivery::find($id);

        if (!$delivery) {
            return response()->json([
                "message" => "Delivery not found"
            ], 404);
        }
        $delivery->delete();

        return response()->json([
            "data" => $delivery,
            "message" => "Delete delivery Successfully"
        ]);
    }
}
