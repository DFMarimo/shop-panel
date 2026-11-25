<?php

namespace App\Actions\Category;

use App\DataTransferObjects\CategoryData;
use App\Exceptions\Category\InvalidParentException;
use App\Exceptions\Category\MaxDepthExceededException;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class UpdateCategoryAction
{
    public function execute(Category $category, CategoryData $data): Category
    {
        return DB::transaction(function () use ($category, $data) {
            $parentChanged = $data->parentId !== $category->parent_id;

            if ($parentChanged) {
                $this->moveToNewParent($category, $data->parentId);
            }

            $category->name = $data->name;
            $category->is_active = $data->isActive;
            $category->save();

            return $category->refresh();
        });
    }

    private function moveToNewParent(Category $category, ?int $newParentId): void
    {
        $this->guardAgainstCircularReference($category, $newParentId);

        $newLevel = 1;

        if ($newParentId !== null) {
            $parent = Category::query()->find($newParentId);

            if (! $parent) {
                throw new InvalidParentException('دسته والد جدید یافت نشد.');
            }

            $newLevel = $parent->level + 1;
        }

        // عمق زیردرخت فعلی (بدون خود دسته) را حساب می‌کنیم تا مطمئن شویم
        // جابه‌جایی باعث عبور فرزندانش از سطح ۳ نمی‌شود.
        $deepestChildDepth = $this->deepestDescendantDepth($category);

        if ($newLevel + $deepestChildDepth > Category::MAX_LEVEL) {
            throw new MaxDepthExceededException();
        }

        $category->parent_id = $newParentId;
        $category->level = $newLevel;
        $category->save();

        $this->recalculateDescendantLevels($category->fresh());
    }

    private function guardAgainstCircularReference(Category $category, ?int $newParentId): void
    {
        if ($newParentId === null) {
            return;
        }

        if ($newParentId === $category->id) {
            throw new InvalidParentException('یک دسته نمی‌تواند والد خودش باشد.');
        }

        if (in_array($newParentId, $this->descendantIds($category), true)) {
            throw new InvalidParentException('والد جدید نمی‌تواند یکی از زیرشاخه‌های خود دسته باشد.');
        }
    }

    private function descendantIds(Category $category): array
    {
        $ids = [];

        foreach ($category->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $this->descendantIds($child));
        }

        return $ids;
    }

    private function deepestDescendantDepth(Category $category, int $depth = 0): int
    {
        $max = $depth;

        foreach ($category->children as $child) {
            $max = max($max, $this->deepestDescendantDepth($child, $depth + 1));
        }

        return $max;
    }

    private function recalculateDescendantLevels(Category $category): void
    {
        foreach ($category->children as $child) {
            $child->level = $category->level + 1;
            $child->save();
            $this->recalculateDescendantLevels($child->fresh());
        }
    }
}
