<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // GET /api/categories
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->categories
        );
    }

    // POST /api/categories
    public function store(Request $request)
    {
        $category = $request->user()->categories()->create(
            $request->validate([
                'name'  => 'required|string|max:255',
                'color' => 'nullable|string|max:7',
            ])
        );
        return response()->json($category, 201);
    }

    // PUT /api/categories/{id}
    public function update(Request $request, Category $category)
    {
        $this->authorize('update', $category);
        $category->update($request->validate([
            'name'  => 'sometimes|string|max:255',
            'color' => 'nullable|string|max:7',
        ]));
        return response()->json($category);
    }

    // DELETE /api/categories/{id}
    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);
        $category->delete();
        return response()->json(null, 204);
    }
}