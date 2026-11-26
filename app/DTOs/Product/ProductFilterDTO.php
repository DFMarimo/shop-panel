<?php

declare(strict_types=1);

namespace App\DTOs\Product;

final class ProductFilterDTO
{
    public function __construct(
        public readonly ?string $categorySlug = null,
        public readonly ?string $search = null,
        public readonly ?int    $minPrice = null,
        public readonly ?int    $maxPrice = null,
        public readonly ?string $status = 'active',
        public readonly bool    $featuredOnly = false,
        public readonly string  $sort = 'latest',
        public readonly int     $perPage = 12,
        public readonly int     $page = 1,
    )
    {
    }

    /**
     * ساخت از آرایه خام — چه از $request->query() در Blade، چه از $request->validated() در API.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            categorySlug: $data['category'] ?? null,
            search: $data['q'] ?? $data['search'] ?? null,
            minPrice: isset($data['min_price']) && $data['min_price'] !== ''
                ? (int)$data['min_price']
                : null,
            maxPrice: isset($data['max_price']) && $data['max_price'] !== ''
                ? (int)$data['max_price']
                : null,
            status: $data['status'] ?? 'active',
            featuredOnly: (bool)($data['featured'] ?? false),
            sort: $data['sort'] ?? 'latest',
            perPage: isset($data['per_page']) ? min((int)$data['per_page'], 100) : 12,
            page: isset($data['page']) ? max((int)$data['page'], 1) : 1,
        );
    }
}
