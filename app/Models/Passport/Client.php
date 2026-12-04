<?php

namespace App\Models\Passport;

use Illuminate\Contracts\Auth\Authenticatable;
use Laravel\Passport\Client as PassportClient;

class Client extends PassportClient
{
    /**
     * Aplikasi milik Pabalu sendiri (client tanpa owner, dibuat lewat artisan) tidak perlu
     * layar persetujuan: pengguna langsung diteruskan, sehingga SSO terasa mulus.
     */
    public function skipsAuthorization(Authenticatable $user, array $scopes): bool
    {
        return $this->firstParty();
    }
}
