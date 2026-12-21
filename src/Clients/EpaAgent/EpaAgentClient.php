<?php

namespace Bibrokhim\HttpClients\Clients\EpaAgent;

use Bibrokhim\HttpClients\Clients\BaseClient;

class EpaAgentClient extends BaseClient
{
    public const USER_TYPE_ADMIN = 'Admin';

    public const USER_TYPE_DEALER = 'Dealer';

    public const USER_TYPE_CURATOR = 'Curator';

    public const ALL_DEALERS = 'all';

    /**
     * epa-agent scopes data by X-User-Dealers; without it, by the dealers assigned to the X-User-Email employee.
     *
     * @param  \Illuminate\Contracts\Auth\Authenticatable|mixed  $user
     */
    public function forScope($user, string $userType, ?string $dealers = null): self
    {
        return $this->withHeaders(array_filter([
            'X-User-ID' => (string) $user->id,
            'X-User-Type' => $userType,
            'X-User-Platform' => request()->header('X-User-Platform', 'web'),
            'X-User-Dealers' => $dealers,
            'X-User-Email' => $user->email,
        ], fn (?string $value): bool => $value !== null && $value !== ''));
    }
}
