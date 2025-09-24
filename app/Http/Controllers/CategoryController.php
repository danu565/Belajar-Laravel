<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function products(Category $category)
    {
        return ProductResource::collection($category->products);
    }

    public function index()
    {
        return Category::with('products')->get();
    }

    public function store(StoreCategoryRequest $request)
    {
        try {

            $this->authorize('create', Category::class);

            $category = Category::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
            ]);
            return response()->json($category, 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Hanya admin  boleh menambahkan Category.',
                'error'   => $e->getMessage(),
            ], 403);
        }
    }

    public function show(Category $category)
    {
        return new CategoryResource($category->load('products'));
    }

    public function update(StoreCategoryRequest $request, Category $category)
    {
        try {
            $this->authorize('update', $category);
            $category->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
            ]);
            return response()->json($category, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Hanya admin yang  boleh update Category.',
                'error'   => $e->getMessage(),
            ], 403); 
        }
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(null, 204);
    }

}
