<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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

        $validator = Validator::make($request->all(), [
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => $skuRule,
            'unit' => ['required', 'string', 'max:20'],

            'cost_price' => ['required', 'numeric', 'min:0'],

            // KG price is now optional
            'kg_price' => ['nullable', 'numeric', 'min:0'],

            // Bag fields are optional, but if bag selling is needed both must be filled
            'bag_weight' => ['nullable', 'numeric', 'min:0.001'],
            'bag_price' => ['nullable', 'numeric', 'min:0.01'],

            // Legacy field
            'selling_price' => ['nullable', 'numeric', 'min:0'],

            'stock_quantity' => ['required', 'numeric', 'min:0'],
            'reorder_level' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validator->after(function ($validator) use ($request) {
            $kgPrice = (float) ($request->input('kg_price') ?? 0);
            $bagWeight = (float) ($request->input('bag_weight') ?? 0);
            $bagPrice = (float) ($request->input('bag_price') ?? 0);

            $hasKgSelling = $kgPrice > 0;
            $hasBagSelling = $bagWeight > 0 && $bagPrice > 0;

            if (!$hasKgSelling && !$hasBagSelling) {
                $validator->errors()->add(
                    'kg_price',
                    'Please enter either KG/Unit price or Bag price with bag weight.'
                );
            }

            if ($bagWeight > 0 && $bagPrice <= 0) {
                $validator->errors()->add(
                    'bag_price',
                    'Bag price is required when bag weight is entered.'
                );
            }

            if ($bagPrice > 0 && $bagWeight <= 0) {
                $validator->errors()->add(
                    'bag_weight',
                    'Bag weight is required when bag price is entered.'
                );
            }
        });

        return $validator->validate();
    }

    private function prepareProductData(array $validated, Request $request): array
    {
        $kgPrice = (float) ($validated['kg_price'] ?? 0);
        $bagWeight = (float) ($validated['bag_weight'] ?? 0);
        $bagPrice = (float) ($validated['bag_price'] ?? 0);

        /*
         |--------------------------------------------------------------------------
         | KG price optional
         |--------------------------------------------------------------------------
         | If product sells only by bag, kg_price becomes 0.
         | POS will not allow KG sale when kg_price is 0.
         */
        $validated['kg_price'] = $kgPrice > 0 ? $kgPrice : 0;

        /*
         |--------------------------------------------------------------------------
         | Bag fields optional
         |--------------------------------------------------------------------------
         */
        if ($bagWeight > 0 && $bagPrice > 0) {
            $validated['bag_weight'] = $bagWeight;
            $validated['bag_price'] = $bagPrice;
        } else {
            $validated['bag_weight'] = null;
            $validated['bag_price'] = null;
        }

        /*
         |--------------------------------------------------------------------------
         | Legacy selling_price
         |--------------------------------------------------------------------------
         | Keep this value for old reports / old code compatibility.
         | But actual KG selling is controlled only by kg_price.
         */
        if ($kgPrice > 0) {
            $validated['selling_price'] = $kgPrice;
        } elseif ($bagWeight > 0 && $bagPrice > 0) {
            $validated['selling_price'] = round($bagPrice / $bagWeight, 2);
        } else {
            $validated['selling_price'] = 0;
        }

        if (!$request->has('supplier_id') || empty($validated['supplier_id'])) {
            $validated['supplier_id'] = null;
        }

        return $validated;
    }
}
