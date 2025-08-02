<?php

declare(strict_types=1);

namespace Modules\User\Services;

use App\Models\AdminList;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login($data)
    {
        $admin = AdminList::where('email', $data['email'])->first();

        if (empty($admin)) {
            return;
        }

        if (! Hash::check($data['password'], $admin->password)) {
            return;
        }

        return $admin->remember_token;
    }
}
