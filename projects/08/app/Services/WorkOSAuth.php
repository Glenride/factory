<?php

namespace App\Services;

use WorkOS\UserManagement;
use WorkOS\WorkOS;

class WorkOSAuth
{
    private UserManagement $users;

    public function __construct(?UserManagement $users = null)
    {
        $this->users = $users ?? new UserManagement();
    }

    /*
     * Sign-in is the shared Albert Pass WorkOS application: the client id and
     * API key come from the environment, so every app on the platform signs in
     * with the same WorkOS application while each app keeps its own user rows.
     */
    public function isConfigured(): bool
    {
        $clientId = trim((string) config('workos.client_id'));
        $apiKey = trim((string) config('workos.api_key'));

        return $clientId !== ''
            && $apiKey !== ''
            && ! str_contains($clientId, 'replace-with-')
            && ! str_contains($apiKey, 'replace-with-');
    }

    public function signInUrl(): string
    {
        WorkOS::setApiKey((string) config('workos.api_key'));
        WorkOS::setClientId((string) config('workos.client_id'));

        return $this->users->getAuthorizationUrl(
            (string) config('workos.redirect_url'),
            json_encode(['intent' => 'sign_in']),
            UserManagement::AUTHORIZATION_PROVIDER_AUTHKIT
        );
    }

    /*
     * WorkOS redirects to WORKOS_REDIRECT_URL?code=... and this exchanges the
     * code for the signed-in user.
     */
    public function userFromAuthorizationCode(string $code): array
    {
        WorkOS::setApiKey((string) config('workos.api_key'));

        $response = $this->users->authenticateWithCode(
            (string) config('workos.client_id'),
            $code
        );

        $user = $response->user;
        $name = trim((string) ($user->firstName ?? '').' '.(string) ($user->lastName ?? ''));

        return [
            'workos_id' => $user->id,
            'email' => (string) $user->email,
            'name' => $name !== '' ? $name : (string) $user->email,
        ];
    }
}
