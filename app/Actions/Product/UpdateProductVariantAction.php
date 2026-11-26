<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\DTOs\Product\ProductVariantDTO;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

final class UpdateProductVariantAction
{
    public function execute(ProductVariant $variant, ProductVariantDTO $data): ProductVariant
    {
        return DB::transaction(function () use ($variant, $data) {
            if ($data->isDefault) {
                $variant->product->variants()
                    ->where('id', '!=', $variant->id)
                    ->update(['is_default' => false]);
            }

            $variant->update($data->toArray());

            if (!empty($data->attributeValueIds)) {
                $variant->attributeValues()->sync($data->attributeValueIds);
            }

            return $variant->fresh('attributeValues.attribute');
        });
    }
}
