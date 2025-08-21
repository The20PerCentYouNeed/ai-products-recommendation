<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class RecommendationService
{
    public static function forProduct(Product $product, int $userId, int $limit = 5, array $filters = []): Collection
    {
        return Product::search($product->embedding->vector)
            ->query(function ($query) use ($product, $filters, $userId) {
                $query->where('user_id', $userId)
                    ->where('id', '!=', $product->id);

                $groupId = $product->google_feed_data['item_group_id'] ?? null;
                if ($groupId) {
                    $query->whereRaw("(google_feed_data->>'item_group_id') IS DISTINCT FROM ?", [$groupId]);
                }

                if (isset($filters['max_price'])) {
                    $query->where('price', '<', $filters['max_price']);
                }

                if (isset($filters['color'])) {
                    $query->where('color', $filters['color']);
                }
            })
            ->take($limit)
            ->get();
    }
}
