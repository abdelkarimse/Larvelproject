<?php

namespace App\Services;

use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\ProviderInterface;
use Laravel\Socialite\Two\User as SocialiteUser;
use Illuminate\Support\Arr;

class KeycloakProviderService extends AbstractProvider implements ProviderInterface
{
    protected $scopes = ['openid'];

    protected function getAuthUrl($state)
    {
        \Log::info('Building Keycloak auth URL', ['state' => $state]);
        return $this->buildAuthUrlFromBase(
            rtrim(config('services.keycloak.base_url'), '/') . '/protocol/openid-connect/auth',
            $state
        );
    }

    protected function getTokenUrl()
    {
        $url = rtrim(config('services.keycloak.base_url'), '/') . '/protocol/openid-connect/token';
        \Log::info('Keycloak token URL', ['url' => $url]);
        return $url;
    }

    protected function getUserByToken($token)
    {
        \Log::info('Fetching user info from Keycloak');
        $response = $this->getHttpClient()->get(
            rtrim(config('services.keycloak.base_url'), '/') . '/protocol/openid-connect/userinfo',
            [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]
        );

        $user = json_decode((string) $response->getBody(), true);
        \Log::info('User info retrieved', ['user_id' => $user['sub'] ?? null]);
        return $user;
    }

    protected function mapUserToObject(array $user)
    {
        \Log::info('Mapping Keycloak user to SocialiteUser object', ['id' => $user['sub'] ?? null]);
        return (new SocialiteUser())->map([
            'id'    => $user['sub'] ?? null,
            'name'  => $user['name'] ?? null,
            'email' => $user['email'] ?? null,
        ]);
    }

    protected function getTokenFields($code)
    {
        \Log::info('Building token request fields', ['code' => $code]);
        return [
            'grant_type'    => 'authorization_code',
            'client_id'     => config('services.keycloak.client_id'),
            'client_secret' => config('services.keycloak.client_secret'),
            'redirect_uri'  => config('services.keycloak.redirect'),
            'code'          => $code,
        ];
    }

    protected function getCodeFields($state = null)
    {
        \Log::info('Building code fields', ['state' => $state]);
        return array_merge(
            parent::getCodeFields($state),
            ['response_mode' => 'query']
        );
    }

    protected function hasInvalidState()
    {
        return false;
    }

    public function user()
    {
        $code = request()->get('code');

        if (!$code) {
            \Log::error('Authorization code missing in callback URL');
            throw new \Exception('Authorization code missing in callback URL');
        }

        \Log::info('Authorization code received', ['code' => substr($code, 0, 20) . '...']);

        // Request access token from Keycloak
        $tokenResponse = $this->getHttpClient()->post($this->getTokenUrl(), [
            'form_params' => $this->getTokenFields($code),
        ]);

        $response = json_decode((string) $tokenResponse->getBody(), true);
        \Log::info('Access token response received', ['expires_in' => $response['expires_in'] ?? null]);

        $token = Arr::get($response, 'access_token');

        $user = $this->mapUserToObject(
            $this->getUserByToken($token)
        );

        return $user->setToken($token)
                    ->setRefreshToken(Arr::get($response, 'refresh_token'))
                    ->setExpiresIn(Arr::get($response, 'expires_in'));
    }
}
