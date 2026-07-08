<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category', 'supplier')
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('name', 'like', "%{$request->search}%")
                        ->orWhere('sku', 'like', "%{$request->search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $validated = $this->prepareProductData($validated, $request);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product added successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product->id);

        $validated = $this->prepareProductData($validated, $request);

        $validated['is_active'] = $request->boolean('is_active');

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    private function validateProduct(Request $request, ?int $productId = null): array
    {
        $skuRule = $productId
            ? 'required|string|max:255|unique:products,sku,' . $productId
            : 'required|string|max:255|unique:products,sku';

        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],

            'name' => ['required', 'string', 'max:255'],
            'sku' => $skuRule,

            'unit' => ['required', 'string', 'max:20'],

            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'kg_price' => ['required', 'numeric', 'min:0'],

            'bag_weight' => ['nullable', 'numeric', 'min:0.001'],
            'bag_price' => ['nullable', 'numeric', 'min:0.01'],

            'stock_quantity' => ['required', 'numeric', 'min:0'],
            'reorder_level' => ['required', 'numeric', 'min:0'],

            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function prepareProductData(array $validated, Request $request): array
    {
        $validated['selling_price'] = $validated['kg_price'];

        if (empty($validated['bag_weight']) || empty($validated['bag_price'])) {
            $validated['bag_weight'] = null;
            $validated['bag_price'] = null;
        }

        if (!$request->has('supplier_id') || empty($validated['supplier_id'])) {
            $validated['supplier_id'] = null;
        }

        return $validated;
    }
}
