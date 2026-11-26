<?php

declare(strict_types=1);

namespace App\DTOs\Product;

use App\Models\ProductVariant;

final class ProductVariantDTO
{
    public function __construct(
        public readonly ?int    $id,
        public readonly ?int    $productId,
        public readonly ?string $sku,
        public readonly int     $price,
        public readonly int     $stock,
        public readonly bool    $isDefault,
        public readonly array   $attributeValueIds = [],
        public readonly array   $attributes = [],
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: isset($data['id']) ? (int)$data['id'] : null,
            productId: isset($data['product_id']) ? (int)$data['product_id'] : null,
            sku: $data['sku'] ?? null,
            price: (int)$data['price'],
            stock: (int)($data['stock'] ?? 0),
            isDefault: (bool)($data['is_default'] ?? false),
            attributeValueIds: array_values(array_map(
                'intval',
                $data['attribute_value_ids'] ?? []
            )),
        );
    }

    public static function fromModel(ProductVariant $variant): self
    {
        $variant->loadMissing('attributeValues.attribute');

        $attributes = $variant->attributeValues->map(fn($value) => [
            'attribute_id' => $value->variant_attribute_id,
            'attribute_name' => $value->attribute?->name,
            'value_id' => $value->id,
            'value' => $value->value,
        ])->all();

        return new self(
            id: $variant->id,
            productId: $variant->product_id,
            sku: $variant->sku,
            price: $variant->price,
            stock: $variant->stock,
            isDefault: (bool)$variant->is_default,
            attributeValueIds: $variant->attributeValues->pluck('id')->map(fn($v) => (int)$v)->all(),
            attributes: $attributes,
        );
    }

    /**
     * فقط ستون‌های جدول product_variants — برای create()/update() مدل.
     */
    public function toArray(): array
    {
        return array_filter([
            'sku' => $this->sku,
            'price' => $this->price,
            'stock' => $this->stock,
            'is_default' => $this->isDefault,
        ], fn($value) => $value !== null);
    }

    public function toResponseArray(): array
    {
        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'price' => $this->price,
            'stock' => $this->stock,
            'is_in_stock' => $this->stock > 0,
            'is_default' => $this->isDefault,
            'attributes' => $this->attributes,
            'label' => implode('، ', array_column($this->attributes, 'value')),
        ];
    }
}
