<?php

namespace App\Actions\Category;

use App\DataTransferObjects\CategoryData;
use App\Exceptions\Category\InvalidParentException;
use App\Exceptions\Category\MaxDepthExceededException;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateCategoryAction
{
    public function execute(CategoryData $data): Category
    {
        return DB::transaction(function () use ($data) {
            $level = 1;
            $parent = null;

            if ($data->parentId !== null) {
                $parent = Category::query()->find($data->parentId);

                if (! $parent) {
                    throw new InvalidParentException('دسته والد یافت نشد.');
                }

                if (! $parent->is_active) {
                    throw new InvalidParentException('دسته والد غیرفعال است و نمی‌تواند میزبان زیرشاخه‌ی جدید باشد.');
                }

                $level = $parent->level + 1;

                if ($level > Category::MAX_LEVEL) {
                    throw new MaxDepthExceededException();
                }
            }

            return Category::query()->create([
                'parent_id' => $parent?->id,
                'name'      => $data->name,
                'slug'      => $this->uniqueSlug($data->name),
                'level'     => $level,
                'is_active' => $data->isActive,
            ]);
        });
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $i = 1;

        while (Category::query()->withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
