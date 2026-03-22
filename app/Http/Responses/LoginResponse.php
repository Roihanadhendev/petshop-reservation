<?php

namespace App\Http\Responses;

use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    /**
     * Redirect users to the appropriate dashboard based on their role.
     */
    public function toResponse($request): Response
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $redirect = match ($user->role) {
            'owner' => route('dashboard'),
            'admin' => route('pos.index'),
            'pelanggan' => route('customer.booking'),
            default => route('dashboard'),
        };

        return redirect()->intended($redirect);
    }
}
