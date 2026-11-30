<?php

namespace App\Http\Responses;

use Laravel\Fortify\Http\Responses\RegisterResponse;

class RegistrationResponse extends RegisterResponse
{
    public function toResponse($request)
    {
        if (! $request->wantsJson()) {
            $request->session()->flash('registration_confirmation', 'Je SmilePro-account is aangemaakt.');
        }

        return parent::toResponse($request);
    }
}
