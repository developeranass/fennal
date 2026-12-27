<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        return Order::latest('id')->get();
    }

    public function store(Request $request)
    {
        return response()->json(Order::create($this->rules($request)), 201);
    }

    public function update(Request $request, Order $order)
    {
        $order->update($this->rules($request));

        return $order;
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->noContent();
    }

    private function rules(Request $request): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'product' => ['required', 'string', 'max:60'],
            'bag_kg' => ['required', 'integer', 'min:1', 'max:25'],
            'payment_received' => ['required', 'boolean'], 
            'payment_date' => ['nullable', 'required_if:payment_received,0', 'date'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'rate_per_kg' => ['required', 'numeric', 'min:1', 'max:100000'],
            'status' => ['required', Rule::in(['pending', 'delivered', 'cancelled'])],
        ]);
    }
}