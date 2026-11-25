<?php

namespace App\Exceptions\Category;

class CategoryNotLeafException extends CategoryException
{
    public function __construct()
    {
        parent::__construct('محصول فقط می‌تواند به یک دسته‌ی برگ (بدون زیرشاخه) متصل شود.');
    }

    public function statusCode(): int
    {
        return 422;
    }
}
