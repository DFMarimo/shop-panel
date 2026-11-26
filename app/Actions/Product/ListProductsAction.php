<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\DTOs\Product\ProductDTO;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ListProductsAction
{
    public function execute(ProductDTO $filters): LengthAwarePaginator
    {
        $category = $filters->categorySlug
            ? Category::where('slug', $filters->categorySlug)->first()
            : null;

        return Product::query()
            ->select(['id', 'category_id', 'name', 'slug', 'base_price', 'sale_price', 'status', 'is_featured', 'created_at'])
            ->when($filters->status, fn($q) => $q->where('status', $filters->status))
            ->when($filters->featuredOnly, fn($q) => $q->where('is_featured', true))
            ->when($category, fn($q) => $q->where('category_id', $category->id))
            ->when($filters->search, fn($q) => $q->whereFullText('name', $filters->search))
            ->when($filters->minPrice, fn($q) => $q->where('base_price', '>=', $filters->minPrice))
            ->when($filters->maxPrice, fn($q) => $q->where('base_price', '<=', $filters->maxPrice))
            ->when($filters->sort === 'price_asc', fn($q) => $q->orderBy('base_price'))
            ->when($filters->sort === 'price_desc', fn($q) => $q->orderByDesc('base_price'))
            ->when($filters->sort === 'latest' || $filters->sort === null, fn($q) => $q->latest())
            ->with(['primaryImage:id,product_id,path'])
            ->withMin('variants', 'price')
            ->withMax('variants', 'price')
            ->paginate($filters->perPage, page: $filters->page)
            ->withQueryString();
    }
}
