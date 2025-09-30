<?php

namespace App\Http\Controllers;

use App\Models\{Order, OrderItem, Product};
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $svc) {}

    public function index() {
        $items = Order::latest()->paginate(20);
        return view('admin.orders.index', compact('items'));
    }

    public function show(Order $order) {
        $order->load('items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function store(Request $request) {
        $order = $this->svc->createFromPublicForm($request->all());
        return redirect()->route('admin.orders.show', $order)->with('ok','Order created');
    }

    public function addItem(Order $order, Request $request) {
        $this->svc->addItem($order, $request->all());
        return back()->with('ok','Item added');
    }

    public function removeItem(Order $order, OrderItem $item) {
        $this->svc->removeItem($order, $item);
        return back()->with('ok','Item removed');
    }

    public function destroy(Order $order) {
        $order->delete();
        return back()->with('ok','Deleted');
    }
}
