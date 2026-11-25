<?php

namespace App\DTOs\Auth;

final readonly class SendOtpDTO
{
    public function __construct(
        public string $phone,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
        );
    }
}
