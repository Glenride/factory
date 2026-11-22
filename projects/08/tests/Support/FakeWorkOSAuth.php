<?php

namespace Tests\Support;

use App\Services\WorkOSAuth;

/*
 * Stands in for the shared Albert Pass WorkOS application: it returns a fixed
 * WorkOS user instead of calling the WorkOS API, so the callback path that
 * creates app_08_users rows can be tested.
 */
class FakeWorkOSAuth extends WorkOSAuth
{
    public function __construct(
        private bool $configured = true,
        private ?string $failure = null,
    ) {
    }

    public function isConfigured(): bool
    {
        return $this->configured;
    }

    public function signInUrl(): string
    {
        return 'https://api.workos.com/user_management/authorize?client_id=shared_albert_pass&provider=authkit';
    }

    public function userFromAuthorizationCode(string $code): array
    {
        if ($this->failure !== null) {
            throw new \RuntimeException($this->failure);
        }

        return [
            'workos_id' => 'user_workos_alicia',
            'email' => 'alicia@example.com',
            'name' => 'Alicia Owens',
        ];
    }
}
