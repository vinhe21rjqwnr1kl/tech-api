<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
    {
        try {
            return Product::with(['category', 'brand'])->orderBy('created_at', 'desc')->get();
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validate request
       $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'img_url' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',  //validate img_url

        ]);
         if ($request->hasFile('img_url')) {
        $file = $request->file('img_url');
        $path = $file->store('products', 'public');
        $data['img_url'] = $path;
    }

        //create a new product

        // $product = Product::create([
        //     'name' => $request->name,
        //     'description' => $request->description,
        //     'price' => $request->price,
        //     'category_id' => $request->category_id,
        //     'brand_id' => $request->brand_id,
        //     'img_url' => $request->img_url,  //save img_url
        // ]);

           $product = Product::create($data);
        return response()->json($product, 201); //return created product with 201 status
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::with(['category', 'brand'])->findOrFail($id); //find product by id
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $id)
{
    $data = $request->validate([
        'name' => 'required|string',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'brand_id' => 'required|exists:brands,id',
        'img_url' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $product = Product::findOrFail($id);

    // ✅ nếu có ảnh mới
    if ($request->hasFile('img_url')) {

        // (OPTIONAL nhưng nên có) xoá ảnh cũ
        if ($product->img_url) {
            Storage::disk('public')->delete($product->img_url);
        }

        $file = $request->file('img_url');
        $path = $file->store('products', 'public');

        $data['img_url'] = $path;
    }

    $product->update($data);

    // 🔥 reload lại data mới nhất
    $product->refresh();

    return response()->json($product);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Product delected successfully']);
    }
}
