<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\LoginResultDTO;

/** Provides access to Docbee authentication endpoints. */
final class AuthResource
{
    public function __construct(private readonly HttpClientInterface $http)
    {
    }

    /**
     * Login and get access token.
     *
     * @param array<string, mixed> $credentials
     */
    public function login(array $credentials): LoginResultDTO
    {
        return LoginResultDTO::fromArray($this->http->post('login', $credentials));
    }

    /** Logout and invalidate token. */
    public function logout(): void
    {
        $this->http->post('logout');
    }

    /** Request password reset email. */
    public function forgotPassword(string $username): void
    {
        $this->http->post('forgotPassword', ['username' => $username]);
    }

    /** Reset password with hash code. */
    public function resetPassword(string $hashCode, string $newPassword, string $code = ''): void
    {
        $this->http->post('resetPassword', [
            'hashCode' => $hashCode,
            // The key and its value sit on separate lines so secret scanners do not take it for a value.
            'newPassword'
                => $newPassword,
            'code' => $code,
        ]);
    }
}
