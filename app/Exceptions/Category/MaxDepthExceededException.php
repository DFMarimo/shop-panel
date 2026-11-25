<?php

namespace App\Exceptions\Category;

class MaxDepthExceededException extends CategoryException
{
    public function __construct()
    {
        parent::__construct('حداکثر عمق مجاز دسته‌بندی (۳ سطح) رعایت نمی‌شود.');
    }

    public function statusCode(): int
    {
        return 422;
    }
}
