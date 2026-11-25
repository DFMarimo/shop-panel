<?php

namespace App\Actions\Category;

use App\Models\Category;
use Illuminate\Support\Collection;

/**
 * کل درخت (یا فقط بخش فعال آن) را به‌صورت تو در تو برمی‌گرداند؛
 * هم برای خروجی JSON مناسب است و هم برای رندر یک select تو در تو در Blade.
 */
class ListCategoryTreeAction
{
    public function execute(bool $onlyActive = true): Collection
    {
        $query = Category::query()->roots();

        if ($onlyActive) {
            $query->active()->with([
                'children' => fn ($q) => $q->active(),
                'children.children' => fn ($q) => $q->active(),
            ]);
        } else {
            $query->with('children.children');
        }

        return $query->get();
    }
}
