<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Models\ProductVariant;
use RuntimeException;

final class DeleteProductVariantAction
{
    public function execute(ProductVariant $variant): bool
    {
        if ($variant->product->variants()->count() <= 1) {
            throw new RuntimeException('حداقل یک variant باید برای هر محصول باقی بماند.');
        }

        $wasDefault = $variant->is_default;
        $productId = $variant->product_id;

        $deleted = (bool)$variant->delete();

        if ($deleted && $wasDefault) {
            ProductVariant::where('product_id', $productId)->first()?->update(['is_default' => true]);
        }

        return $deleted;
    }
}
