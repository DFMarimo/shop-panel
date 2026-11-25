<?php

namespace App\DTOs\Auth;

final readonly class RegisterDTO
{
    public function __construct(
        public string|null $name,
        public string|null $lastName,
        public string      $phone,
        public string|null $password,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            lastName: $data['last_name'],
            phone: $data['phone'],
            password: $data['password'],
        );
    }
}
