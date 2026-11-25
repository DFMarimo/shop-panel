<?php

namespace App\Exceptions\Category;

class CategoryHasProductsException extends CategoryException
{
    public function __construct()
    {
        parent::__construct('این دسته دارای محصول است و قابل حذف نیست. ابتدا محصولات را به دسته‌ی دیگری منتقل کنید.');
    }

    public function statusCode(): int
    {
        return 409;
    }
}
