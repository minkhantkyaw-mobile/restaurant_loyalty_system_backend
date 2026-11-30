<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function categories(): JsonResponse
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'sort_order']);

        return response()->json(['categories' => $categories]);
    }

    public function items(Request $request): JsonResponse
    {
        $sort = $request->string('sort')->toString() ?: 'sort_order';

        $items = MenuItem::query()
            ->with('category:id,name')
            ->where('is_active', true)
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')))
            ->when($request->boolean('top_sale'), fn ($q) => $q->where('is_top_sale', true))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where('name', 'like', "%{$search}%");
            })
            ->when($sort === 'price_asc', fn ($q) => $q->orderBy('price'))
            ->when($sort === 'price_desc', fn ($q) => $q->orderByDesc('price'))
            ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
            ->when(! in_array($sort, ['price_asc', 'price_desc', 'name'], true), fn ($q) => $q->orderBy('sort_order'))
            ->get()
            ->map(fn (MenuItem $item) => [
                'id' => $item->id,
                'category_id' => $item->category_id,
                'category_name' => $item->category?->name,
                'name' => $item->name,
                'description' => $item->description,
                'price' => (float) $item->price,
                'image' => $item->image ? asset('storage/'.$item->image) : null,
                'is_top_sale' => $item->is_top_sale,
            ]);

        return response()->json(['items' => $items]);
    }

    public function topSales(): JsonResponse
    {
        $items = MenuItem::query()
            ->where('is_active', true)
            ->where('is_top_sale', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (MenuItem $item) => [
                'id' => $item->id,
                'name' => $item->name,
                'description' => $item->description,
                'price' => (float) $item->price,
                'image' => $item->image ? asset('storage/'.$item->image) : null,
                'is_top_sale' => true,
            ]);

        return response()->json(['items' => $items]);
    }
}
