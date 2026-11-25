<?php

namespace App\Exceptions\Category;

class InvalidParentException extends CategoryException
{
    public function __construct(string $message = 'دسته والد انتخاب‌شده نامعتبر است.')
    {
        parent::__construct($message);
    }

    public function statusCode(): int
    {
        return 422;
    }
}
