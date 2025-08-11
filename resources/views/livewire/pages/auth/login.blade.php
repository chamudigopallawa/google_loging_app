<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full"
                          type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <!-- Google Login Button -->
        <div class="flex items-center justify-center mt-6">
            <a href="{{ route('google-auth') }}"
               class="inline-flex items-center px-4 py-2 border border-white rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.23 9.19 3.64l6.85-6.85C35.77 2.92 30.15 0 24 0 14.6 0 6.38 5.38 2.48 13.22l7.98 6.19C12.38 13.41 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.1 24.5c0-1.57-.14-3.08-.4-4.53H24v9.06h12.6c-.55 2.96-2.23 5.46-4.74 7.14l7.46 5.79c4.35-4 6.78-9.9 6.78-16.46z"/>
                    <path fill="#FBBC05" d="M10.46 28.41c-1.07-3.15-1.07-6.57 0-9.72l-7.98-6.19c-3.43 6.73-3.43 15.37 0 22.1l7.98-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.15 0 11.77-2.02 15.69-5.48l-7.46-5.79c-2.08 1.39-4.73 2.21-8.23 2.21-6.26 0-11.62-3.91-13.54-9.41l-7.98 6.19C6.38 42.62 14.6 48 24 48z"/>
                </svg>
                {{ __('Login with Google') }}
            </a>
        </div>
    </form>
</div>
