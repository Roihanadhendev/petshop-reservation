<?php

namespace App\Http\Responses;

use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Symfony\Component\HttpFoundation\Response;

class RegisterResponse implements RegisterResponseContract
{
    /**
     * Redirect newly registered users based on their role.
     */
    public function toResponse($request): Response
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $redirect = match ($user->role) {
            'owner' => route('dashboard'),
            'admin' => route('pos.index'),
            'pelanggan' => route('customer.booking'),
            default => route('pos.index'),
        };

        return redirect()->intended($redirect);
    }
}
