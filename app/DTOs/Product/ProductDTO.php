<?php

declare(strict_types=1);

namespace App\DTOs\Product;

use App\Models\Product;

final class ProductDTO
{
    public function __construct(
        public readonly ?int    $id,
        public readonly int     $categoryId,
        public readonly string  $name,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $shortDescription,
        public readonly int     $price,
        public readonly ?string $sku,
        public readonly string  $status,
        public readonly bool    $isFeatured,
        public readonly array   $variants = [],
        public readonly ?string $primaryImageUrl = null,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: isset($data['id']) ? (int)$data['id'] : null,
            categoryId: (int)$data['category_id'],
            name: trim((string)$data['name']),
            slug: $data['slug'] ?? null,
            description: $data['description'] ?? null,
            shortDescription: $data['short_description'] ?? null,
            price: (int)$data['base_price'],
            sku: $data['sku'] ?? null,
            status: $data['status'] ?? 'draft',
            isFeatured: (bool)($data['is_featured'] ?? false),
            variants: array_map(
                fn(array $variant) => ProductVariantDTO::fromArray($variant),
                $data['variants'] ?? []
            ),
        );
    }

    public static function fromModel(Product $product): self
    {
        $product->loadMissing(['variants.attributeValues.attribute', 'category', 'primaryImage']);

        return new self(
            id: $product->id,
            categoryId: $product->category_id,
            name: $product->name,
            slug: $product->slug,
            description: $product->description,
            shortDescription: $product->short_description,
            price: $product->price,
            sku: $product->sku,
            status: $product->status,
            isFeatured: (bool)$product->is_featured,
            variants: $product->variants
                ->map(fn($variant) => ProductVariantDTO::fromModel($variant))
                ->all(),
            primaryImageUrl: $product->primaryImage?->path,
        );
    }

    /**
     * فقط فیلدهای ستون جدول products — برای Model::create()/update() استفاده می‌شود.
     * عمداً شامل variants نیست چون variant ها جدا مدیریت می‌شوند.
     */
    public function toArray(): array
    {
        return [
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'short_description' => $this->shortDescription,
            'price' => $this->price,
            'sku' => $this->sku,
            'status' => $this->status,
            'is_featured' => $this->isFeatured,
        ];
    }

    /**
     * آرایه کامل برای خروجی JSON در API (شامل variants و فیلدهای محاسباتی).
     */
    public function toResponseArray(): array
    {
        $minPrice = !empty($this->variants) ? min(array_column($this->variants, 'price')) : $this->price;
        $maxPrice = !empty($this->variants) ? max(array_column($this->variants, 'price')) : $this->price;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'short_description' => $this->shortDescription,
            'base_price' => $this->price,
            'sale_price' => $this->salePrice,
            'final_price' => $this->salePrice ?? $this->price,
            'price_range' => [
                'min' => $minPrice,
                'max' => $maxPrice,
            ],
            'sku' => $this->sku,
            'status' => $this->status,
            'is_featured' => $this->isFeatured,
            'category' => [
                'id' => $this->categoryId,
                'name' => $this->categoryName,
            ],
            'primary_image' => $this->primaryImageUrl,
            'variants' => array_map(
                fn(App\DTOs\Product\ProductVaraintDTO $variant) => $variant->toResponseArray(),
                $this->variants
            ),
        ];
    }
}
