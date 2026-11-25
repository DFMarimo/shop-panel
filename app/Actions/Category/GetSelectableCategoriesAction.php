<?php

namespace App\Actions\Category;

use App\Models\Category;
use Illuminate\Support\Collection;

/**
 * برای ساخت دراپ‌داون زنجیره‌ای در فرم انتخاب دسته‌ی محصول.
 */
class GetSelectableCategoriesAction
{
    /**
     * فرزندان مستقیم یک دسته؛ اگر parentId خالی باشد، ریشه‌ها برگردانده می‌شوند.
     * رابط کاربری با این متد، سطح به سطح دراپ‌داون را پر می‌کند.
     */
    public function children(?int $parentId = null): Collection
    {
        return Category::query()
            ->active()
            ->where('parent_id', $parentId)
            ->orderBy('name')
            ->get();
    }

    /**
     * همه‌ی دسته‌های برگ (بدون زیرشاخه) در کل درخت.
     * این‌ها تنها گزینه‌های مجاز برای اتصال نهایی به یک محصول‌اند.
     */
    public function leaves(): Collection
    {
        return Category::query()
            ->active()
            ->leaves()
            ->orderBy('name')
            ->get();
    }
}
