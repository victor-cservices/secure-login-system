<?php

namespace App\Services;

use App\Data\LoginData;
use App\Data\RegisterData;
use App\Events\NewUserRegistered;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function __construct(
        private readonly UserRepository $users,
    ) {}

    public function register(RegisterData $data): User
    {
        $user = $this->users->createRegisteredUser($data);

        NewUserRegistered::dispatch($user);

        Auth::login($user);

        return $user;
    }

    public function attemptLogin(LoginData $data): bool
    {
        return Auth::attempt($data->credentials());
    }

    public function logout(): void
    {
        Auth::logout();
    }
}
