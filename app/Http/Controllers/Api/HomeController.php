<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        $banners = Banner::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Banner $banner) => [
                'id' => $banner->id,
                'title' => $banner->title,
                'image' => $banner->image ? asset('storage/'.$banner->image) : null,
                'link_type' => $banner->link_type,
            ]);

        $topSales = MenuItem::query()
            ->where('is_active', true)
            ->where('is_top_sale', true)
            ->orderBy('sort_order')
            ->limit(10)
            ->get()
            ->map(fn (MenuItem $item) => $this->menuPayload($item));

        return response()->json([
            'member' => [
                'name' => $user->name,
                'member_code' => $user->member_code,
                'points_balance' => $user->points_balance,
                'avatar' => $user->avatar ? asset('storage/'.$user->avatar) : null,
            ],
            'banners' => $banners,
            'top_sales' => $topSales,
        ]);
    }

    private function menuPayload(MenuItem $item): array
    {
        return [
            'id' => $item->id,
            'name' => $item->name,
            'description' => $item->description,
            'price' => (float) $item->price,
            'image' => $item->image ? asset('storage/'.$item->image) : null,
            'is_top_sale' => $item->is_top_sale,
        ];
    }
}
