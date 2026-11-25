<?php

namespace App\Actions\Category;

use App\Exceptions\Category\CategoryNotLeafException;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AssignProductCategoryAction
{
    public function execute(Product $product, int $categoryId): Product
    {
        $category = Category::query()->active()->find($categoryId);

        if (!$category) {
            throw new ModelNotFoundException('دسته‌بندی انتخاب‌شده یافت نشد.');
        }

        if ($category->children()->exists()) {
            throw new CategoryNotLeafException();
        }

        $product->category_id = $category->id;
        $product->save();

        return $product;
    }
}
