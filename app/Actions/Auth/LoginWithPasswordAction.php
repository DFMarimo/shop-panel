<?php

namespace App\Actions\Auth;

use App\DTOs\Auth\LoginWithPasswordDTO;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;

final class LoginWithPasswordAction
{
    /**
     * @throws AuthenticationException
     */
    public function handle(LoginWithPasswordDTO $dto): User
    {
        $user = User::query()->where('phone', $dto->phone)->first();

        if (! $user || ! $user->password || ! Hash::check($dto->password, $user->password)) {
            throw new AuthenticationException('شماره تماس یا رمز عبور اشتباه است.');
        }

        return $user;
    }
}
