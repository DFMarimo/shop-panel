<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\DTOs\Product\ProductDTO;
use App\DTOs\Product\ProductVariantDTO;
use App\Models\Product;
use Illuminate\Support\Facades\DB;


final class CreateProductAction
{
    public function __construct(
        private readonly CreateProductVariantAction $createVariant,
    )
    {
    }

    public function execute(ProductDTO $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = Product::create($data->toArray());

            if (empty($data->variants)) {
                $this->createVariant->execute($product, ProductVariantDTO::fromArray([
                    'sku' => $data->sku ?? ('P' . $product->id . '-DEFAULT'),
                    'price' => $data->price,
                    'stock' => 0,
                    'is_default' => true,
                ]));
            } else {
                foreach ($data->variants as $variantData) {
                    $this->createVariant->execute($product, $variantData);
                }
            }

            return $product->fresh(['variants.attributeValues.attribute', 'category', 'images']);
        });
    }
}
