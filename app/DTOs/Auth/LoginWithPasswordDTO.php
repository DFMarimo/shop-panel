<?php

namespace App\DTOs\Auth;

final readonly class LoginWithPasswordDTO
{
    public function __construct(
        public string $phone,
        public string $password,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
            password: $data['password'],
        );
    }
}
