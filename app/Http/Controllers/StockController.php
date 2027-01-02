<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        return Stock::latest('id')->get();
    }

    public function store(Request $request)
    {
        return response()->json(Stock::create($this->rules($request)), 201);
    }

    public function update(Request $request, Stock $stock)
    {
        $stock->update($this->rules($request));

        return $stock;
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();

        return response()->noContent();
    }

    private function rules(Request $request): array
    {
        return $request->validate([
            'brand' => ['required', 'string', 'max:80'],
            'rice_type' => ['required', 'string', 'max:80'],
            'packets' => ['required', 'integer', 'min:1', 'max:100000'],
            'price_per_packet' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'received_on' => ['required', 'date'],
        ]);
    }
    public function adjust(Request $request, Stock $stock)
    {
        $change = (int) $request->validate(['change' => ['required', 'integer', 'in:-1,1']])['change'];

        // one database query, so the count can't go below zero
        $updated = Stock::whereKey($stock->id)
            ->where('packets', '>=', $change < 0 ? 1 : 0)
            ->increment('packets', $change);

        abort_if(! $updated, 422, 'No packets left.');

        return $stock->refresh();
    }


}