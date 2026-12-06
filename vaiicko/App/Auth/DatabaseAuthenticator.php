<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\App;
use Framework\Core\IIdentity;

class DatabaseAuthenticator extends SessionAuthenticator
{
    public function __construct(App $app)
    {
        parent::__construct($app);
    }

    public function login(string $username, string $password): bool
    {
        if (!parent::login($username, $password)) {
            return false;
        }

        if (!session_regenerate_id(true)) {
            parent::logout();
            throw new \RuntimeException('Unable to regenerate the session ID after login.');
        }

        return true;
    }

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $users = User::getAll('username = ?', [$username], limit: 1);
        $user = $users[0] ?? null;

        if ($user === null || !password_verify($password, $user->passwordHash)) {
            return null;
        }

        return new AppIdentity((int)$user->id, $user->username, $user->role);
    }
}
