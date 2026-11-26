<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\DTOs\Product\ProductDTO;
use App\Models\Product;

final class UpdateProductAction
{
    public function execute(Product $product, ProductDTO $data): Product
    {
        $product->update($data->toArray());

        return $product->fresh(['variants.attributeValues.attribute', 'category', 'images']);
    }
}
