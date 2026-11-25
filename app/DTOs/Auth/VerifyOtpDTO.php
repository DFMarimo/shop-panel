<?php

namespace App\DTOs\Auth;

final readonly class VerifyOtpDTO
{
    public function __construct(
        public string $phone,
        public string $otpCode,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
            otpCode: $data['otp_code'],
        );
    }
}
