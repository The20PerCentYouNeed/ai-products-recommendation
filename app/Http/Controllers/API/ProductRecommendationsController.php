<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRecommendationRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\RecommendationService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductRecommendationsController extends Controller
{
    public function __invoke(
        ProductRecommendationRequest $request,
        Product $product,
    ): AnonymousResourceCollection {

        $results = RecommendationService::forProduct(
            $product,
            $request->user()->id,
            $request->input('limit', 6),
            $request->validated(),
        );

        return ProductResource::collection($results);
    }
}
