<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(5);
        return CategoryResource::collection($categories);
    }

    public function show($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                'message' => 'No category found'
            ], 404);
        }
        return new CategoryResource($category);
    }
    // ==================Insert=========================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|min:2|unique:categories,name',
        ]);
        $category = Category::create($validated);
        return new CategoryResource($category);
    }
    // ==============Update===========================
    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                'message' => 'No category found'
            ], 404);
        }
        $validated = $request->validate([
            'name' => 'nullable|string|max:255|min:2|unique:categories,name,' . $id,
        ]);
        $category->update($validated);
        return new CategoryResource($category);
    }
    // =================Delete=========================
    public function destroy($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                'message' => 'No category found'
            ], 404);
        }
        $category->delete();
        return response()->json([
            'message' => 'Category deleted successfully'
        ], 200);
    }
}
