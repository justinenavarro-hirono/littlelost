<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'products'   => Product::with('category')->latest()->paginate(15),
            'categories' => Category::orderBy('name')->get(),
            'stats' => [
                'products'   => Product::count(),
                'categories' => Category::count(),
                'images'     => Product::whereNotNull('image')->count(),
                'soldout'    => Product::where('stock', 0)->count(),
            ],
        ]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:50|unique:categories,name']);
        Category::create($data);

        return back()->with('success', 'Category added.');
    }

    private function rules(bool $imageRequired): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:120',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'sizes'       => 'nullable|string|max:60',
            'image'       => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $data['image'] = $request->file('image')->store('products', 'public');

        Product::create($data);

        // keep the category selected so uploading 100 items is faster
        return redirect()->route('products.index')
            ->with('success', 'Product uploaded successfully!')
            ->withInput($request->only('category_id'));
    }

    public function edit(Product $product)
    {
        return view('admin.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules(false));

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']); // keep old image
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        Storage::disk('public')->delete($product->image);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }
}
