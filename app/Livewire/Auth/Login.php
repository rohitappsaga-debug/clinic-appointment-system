<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class Login extends Component
{
    public $username = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'username' => 'required|string',
        'password' => 'required|string',
    ];

    public function authenticate()
    {
        $this->validate();

        // Always authenticate via email (even if it's not a standard TLD)
        if (!Auth::attempt(['email' => $this->username, 'password' => $this->password], $this->remember)) {
            throw ValidationException::withMessages([
                'username' => trans('auth.failed'),
            ]);
        }

        session()->regenerate();

        return $this->handleRedirect();
    }

    public function handleRedirect()
    {
        $user = Auth::user();
        
        $url = match ($user->role) {
            'super_admin' => route('admin.dashboard'),
            'clinic_admin' => route('clinic.dashboard'),
            'doctor' => route('doctor.dashboard'),
            'receptionist' => route('receptionist.dashboard'),
            'patient' => route('patient.dashboard'),
            'support' => route('support.dashboard'),
            'auditor' => route('auditor.dashboard'),
            default => '/',
        };

        return redirect()->to($url);
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.guest');
    }
}
