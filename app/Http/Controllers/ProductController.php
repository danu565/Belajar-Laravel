<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\AuthorizationException;

class ProductController extends Controller
{
    // GET /products
    public function index()
    {
        return Product::with('category')->get();
    }

    // POST /products

public function store(StoreProductRequest $request)
{
    try {
        // cek policy (ini bisa lempar AuthorizationException)
        $this->authorize('create', Product::class);

        // kalau lolos policy → buat produk
        $product = Product::create($request->all());
        return response()->json($product, 201);

    } catch (AuthorizationException $e) {
        // kalau gagal policy → tangkap dan kasih pesan custom
        return response()->json([
            'message' => 'Hanya admin  boleh menambahkan produk.',
            'error'   => $e->getMessage()
        ], 403);
    }
}

    // GET /products/{id}
    public function show($id)
    {
        return Product::findOrFail($id);
    }

    // PUT /products/{id}
    public function update(Request $request, $id)
    {

        try{
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return response()->json($product, 200);
        $this->authorize('update', $product);
        } catch (AuthorizationException $e) {
            // kalau gagal policy → tangkap dan kasih pesan custom
            return response()->json([
                'message' => 'Hanya admin  boleh update produk.',
                'error'   => $e->getMessage()
            ], 403);
        }
    }

    // DELETE /products/{id}
public function destroy($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json(['message' => 'Product not found'], 404);
    }

    $product->delete();

    return response()->json(['message' => 'Product deleted successfully'], 200);
}
 
    public function search($name)
    {
        return Product::where('name', 'like', "%$name%")->get();
    }

    public function paginate()
    {
        return Product::paginate(10);
    }

}
