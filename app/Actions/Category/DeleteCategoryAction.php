<?php

namespace App\Actions\Category;

use App\Exceptions\Category\CategoryHasChildrenException;
use App\Exceptions\Category\CategoryHasProductsException;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

/**
 * سیاست حذف: Restrict + Soft Delete.
 * اگر دسته زیرشاخه یا محصول داشته باشد، حذف مسدود می‌شود تا هیچ داده‌ای یتیم نشود.
 * در غیر این صورت رکورد soft-delete می‌شود (قابل بازگردانی از پنل مدیریت).
 */
class DeleteCategoryAction
{
    public function execute(Category $category): void
    {
        DB::transaction(function () use ($category) {
            if ($category->children()->exists()) {
                throw new CategoryHasChildrenException();
            }

            if ($category->products()->exists()) {
                throw new CategoryHasProductsException();
            }

            $category->delete();
        });
    }
}
