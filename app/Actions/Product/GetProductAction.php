<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Models\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class GetProductAction
{
    public function execute(int|string $idOrSlug): Product
    {
        $query = Product::query()->with([
            'category',
            'images',
            'variants.attributeValues.attribute',
        ]);

        $product = is_numeric($idOrSlug)
            ? $query->find($idOrSlug)
            : $query->where('slug', $idOrSlug)->first();

        if (!$product) {
            throw new ModelNotFoundException('محصول یافت نشد.');
        }

        return $product;
    }
}
