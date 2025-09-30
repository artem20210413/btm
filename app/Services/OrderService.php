<?php

namespace App\Services;

use App\Models\{Order, OrderItem, Product};
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createFromPublicForm(array $payload): Order
    {
        $v = Validator::make($payload, [
            'customer_name' => ['required','string','max:255'],
            'email' => ['nullable','email'],
            'phone' => ['required','string','max:50'],
            'items' => ['required','array','min:1'],
            'items.*.product_id' => ['required','integer','exists:products,id'],
            'items.*.qty' => ['required','numeric','min:0.01'],
            'items.*.unit' => ['required','string','max:20'],
            'items.*.price_mdl' => ['required','numeric','min:0'],
            'items.*.weight_kg' => ['nullable','numeric','min:0'],
            'items.*.length_m' => ['nullable','numeric','min:0'],
            'items.*.area_m2' => ['nullable','numeric','min:0'],
        ]);
        $data = $v->validate();

        return DB::transaction(function() use ($data) {
            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'],
                'status' => 'new',
                'total_mdl' => 0,
            ]);

            $total = 0;
            foreach ($data['items'] as $row) {
                $subtotal = ($row['price_mdl'] ?? 0) * ($row['qty'] ?? 1);
                $total += $subtotal;
                $order->items()->create([
                    'product_id' => $row['product_id'],
                    'qty' => $row['qty'],
                    'unit' => $row['unit'],
                    'price_mdl' => $row['price_mdl'],
                    'weight_kg' => $row['weight_kg'] ?? null,
                    'length_m' => $row['length_m'] ?? null,
                    'area_m2' => $row['area_m2'] ?? null,
                    'subtotal_mdl' => $subtotal,
                ]);
            }
            $order->update(['total_mdl' => $total]);
            return $order->load('items.product');
        });
    }

    public function addItem(Order $order, array $payload): OrderItem
    {
        $data = Validator::validate($payload, [
            'product_id' => ['required','integer','exists:products,id'],
            'qty' => ['required','numeric','min:0.01'],
            'unit' => ['required','string','max:20'],
            'price_mdl' => ['required','numeric','min:0'],
            'weight_kg' => ['nullable','numeric','min:0'],
            'length_m' => ['nullable','numeric','min:0'],
            'area_m2' => ['nullable','numeric','min:0'],
        ]);
        $data['subtotal_mdl'] = $data['price_mdl'] * $data['qty'];
        $item = $order->items()->create($data);
        $order->update(['total_mdl' => $order->items()->sum('subtotal_mdl')]);
        return $item;
    }

    public function removeItem(Order $order, OrderItem $item): void
    {
        abort_unless($item->order_id === $order->id, 404);
        $item->delete();
        $order->update(['total_mdl' => $order->items()->sum('subtotal_mdl')]);
    }
}
