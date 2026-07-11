<?php

namespace App\Livewire\Patient;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function mount(): void
    {
        if (auth()->check() && auth()->user()?->hasRole('patient')) {
            $this->redirectRoute('patient.dashboard', navigate: false);
        }
    }

    public function login()
    {
        $this->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
                'remember' => ['boolean'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Password wajib diisi.',
            ]
        );

        $credentials = [
            'email' => trim($this->email),
            'password' => $this->password,
            'role' => 'patient',
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials, $this->remember)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password pasien tidak sesuai.',
            ]);
        }

        request()->session()->regenerate();

        return $this->redirectRoute('patient.dashboard', navigate: false);
    }

    public function render()
    {
        return view('livewire.patient.login')
            ->layout('layouts.patient');
    }
}