<?php

namespace App\Actions\Category;

use App\DTOs\Category\CategoryFilterDTO;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SearchCategoriesForAdminAction
{
    public function execute(CategoryFilterDTO $filters): LengthAwarePaginator
    {
        $query = Category::query()
            ->with('parent:id,name')
            ->withCount(['children', 'products']);

        if ($filters->onlyTrashed) {
            $query->onlyTrashed();
        } elseif ($filters->withTrashed) {
            $query->withTrashed();
        }

        if ($filters->search !== null) {
            $query->where('name', 'like', '%' . $this->escapeLike($filters->search) . '%');
        }

        if ($filters->level !== null) {
            $query->where('level', $filters->level);
        }

        if ($filters->isActive !== null) {
            $query->where('is_active', $filters->isActive);
        }

        return $query
            ->orderBy('level')
            ->orderBy('name')
            ->paginate($filters->perPage)
            ->withQueryString();
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['%', '_'], ['\%', '\_'], $value);
    }
}
