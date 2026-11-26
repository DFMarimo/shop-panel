<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Models\Product;
use App\Models\ProductVariant;

/**
 * @param int[] $attributeValueIds
 */
final class FindVariantByAttributesAction
{
    public function execute(Product $product, array $attributeValueIds): ?ProductVariant
    {
        $attributeValueIds = array_values(array_unique($attributeValueIds));
        $count = count($attributeValueIds);

        if ($count === 0) {
            return $product->defaultVariant()->first() ?? $product->variants()->first();
        }

        return $product->variants()
            ->whereHas('attributeValues', function ($q) use ($attributeValueIds) {
                $q->whereIn('variant_attribute_values.id', $attributeValueIds);
            }, '=', $count)
            ->first();
    }
}
