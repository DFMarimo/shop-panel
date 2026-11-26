<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\DTOs\Product\ProductVariantDTO;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

final class CreateProductVariantAction
{
    public function execute(Product $product, ProductVariantDTO $data): ProductVariant
    {
        return DB::transaction(function () use ($product, $data) {
            if ($data->isDefault) {
                $product->variants()->update(['is_default' => false]);
            }

            $variant = $product->variants()->create($data->toArray());

            if (! empty($data->attributeValueIds)) {
                $variant->attributeValues()->sync($data->attributeValueIds);
            }

            return $variant->fresh('attributeValues.attribute');
        });
    }
}
