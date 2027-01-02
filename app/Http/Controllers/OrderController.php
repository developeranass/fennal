<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        return Order::with('items')->latest('id')->get();
    }

    public function store(Request $request)
    {
        return response()->json($this->save(new Order, $this->rules($request)), 201);
    }

    public function update(Request $request, Order $order)
    {
        return $this->save($order, $this->rules($request));
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->noContent();
    }

    private function save(Order $order, array $data): Order
    {
        // all or nothing: a failure won't leave half an order
        return DB::transaction(function () use ($order, $data) {
            $items = collect($data['items'])->map(fn ($i) => $i + [
                'amount' => round($i['bag_kg'] * $i['quantity'] * $i['rate_per_kg'], 2),
            ]);

            $order->fill(Arr::except($data, 'items'));
            $order->total = $items->sum('amount');
            $order->save();

            $order->items()->delete();
            $order->items()->createMany($items->all());

            return $order->load('items');
        });
    }

    private function rules(Request $request): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['pending', 'delivered', 'cancelled'])],
            'payment_received' => ['required', 'boolean'],
            'payment_date' => ['nullable', 'required_if:payment_received,0', 'date'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.product' => ['required', 'string', 'max:60'],
            'items.*.bag_kg' => ['required', 'integer', 'min:1', 'max:25'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'items.*.rate_per_kg' => ['required', 'numeric', 'min:1', 'max:100000'],
        ]);
    }
}