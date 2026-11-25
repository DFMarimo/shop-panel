<?php

namespace App\Actions\Auth;

use App\DTOs\Auth\RegisterDTO;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class RegisterUserAction
{
    /**
     * @throws ValidationException
     */
    public function handle(RegisterDTO $dto): User
    {
        if (User::query()->where('phone', $dto->phone)->exists()) {
            throw ValidationException::withMessages([
                'phone' => 'این شماره تماس قبلا ثبت‌نام کرده است.',
            ]);
        }

        return User::query()->create([
            'name' => $dto->name,
            'last_name' => $dto->lastName,
            'phone' => $dto->phone,
            'password' => Hash::make($dto->password),
            'phone_verified_at' => null,
        ]);
    }
}
