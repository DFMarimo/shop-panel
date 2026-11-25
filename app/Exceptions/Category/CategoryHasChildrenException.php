<?php

namespace App\Exceptions\Category;

class CategoryHasChildrenException extends CategoryException
{
    public function __construct()
    {
        parent::__construct('این دسته دارای زیرشاخه است و قابل حذف نیست. ابتدا زیرشاخه‌ها را حذف یا منتقل کنید.');
    }

    public function statusCode(): int
    {
        return 409;
    }
}
