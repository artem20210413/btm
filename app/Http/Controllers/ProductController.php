<?php

namespace App\Http\Controllers;

use App\Models\{Product, Category, ProductAttribute};
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $items = Product::with('category')->latest()->paginate(20);
        return view('admin.products.index', compact('items'));
    }

    public function create() {
        $categories = Category::orderBy('name')->get();
        $attributes = ProductAttribute::orderBy('name')->get();
        return view('admin.products.create', compact('categories','attributes'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'category_id' => ['required','integer','exists:categories,id'],
            'sku' => ['nullable','string','max:64','unique:products,sku'],
            'slug' => ['required','string','max:255','unique:products,slug'],
            'name' => ['required','string','max:255'],
            'short' => ['nullable','string','max:500'],
            'body' => ['nullable','string'],
            'unit' => ['required','string','max:20'],
            'price_mdl' => ['required','numeric','min:0'],
            'weight_kg_per_m' => ['nullable','numeric','min:0'],
            'is_active' => ['boolean'],
            'attr' => ['array']
        ]);
        $attr = $data['attr'] ?? [];
        unset($data['attr']);
        $product = Product::create($data);

        if ($attr) {
            $sync = [];
            foreach ($attr as $id => $val) {
                $sync[$id] = [
                    'value_string' => is_numeric($val) ? null : (string)$val,
                    'value_numeric' => is_numeric($val) ? (float)$val : null,
                ];
            }
            $product->attributes()->sync($sync);
        }
        return redirect()->route('admin.products.index')->with('ok','Created');
    }

    public function show(Product $product) {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product) {
        $categories = Category::orderBy('name')->get();
        $attributes = ProductAttribute::orderBy('name')->get();
        $pivot = $product->attributes->pluck('pivot','id');
        return view('admin.products.edit', compact('product','categories','attributes','pivot'));
    }

    public function update(Request $request, Product $product) {
        $data = $request->validate([
            'category_id' => ['required','integer','exists:categories,id'],
            'sku' => ['nullable','string','max:64','unique:products,sku,'.$product->id],
            'slug' => ['required','string','max:255','unique:products,slug,'.$product->id],
            'name' => ['required','string','max:255'],
            'short' => ['nullable','string','max:500'],
            'body' => ['nullable','string'],
            'unit' => ['required','string','max:20'],
            'price_mdl' => ['required','numeric','min:0'],
            'weight_kg_per_m' => ['nullable','numeric','min:0'],
            'is_active' => ['boolean'],
            'attr' => ['array']
        ]);
        dd($data);

        $attr = $data['attr'] ?? [];
        unset($data['attr']);
        $product->update($data);

        $sync = [];
        foreach ($attr as $id => $val) {
            $sync[$id] = [
                'value_string' => is_numeric($val) ? null : (string)$val,
                'value_numeric' => is_numeric($val) ? (float)$val : null,
            ];
        }
        $product->attributes()->sync($sync);
        return redirect()->route('admin.products.index')->with('ok','Updated');
    }

    public function destroy(Product $product) {
        $product->delete();
        return back()->with('ok','Deleted');
    }
}
