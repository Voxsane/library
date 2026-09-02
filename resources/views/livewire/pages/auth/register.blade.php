<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    {{-- Header inside card --}}
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 mb-3 border border-emerald-100 shadow-sm">
            <img src="{{ asset('images/logoypa.png') }}" alt="Logo YPA" class="w-9 h-9 object-contain">
        </div>
        <h2 class="font-display text-2xl font-black text-slate-900 tracking-tight">{{ __('auth.register_heading') }}</h2>
        <p class="text-xs text-slate-500 mt-1 font-medium">{{ __('auth.register_subtitle') }}</p>
    </div>

    <form wire:submit="register" class="space-y-4">
        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                {{ __('auth.name_label') }}
            </label>
            <input wire:model="name" id="name" type="text" name="name" required autofocus autocomplete="name"
                   placeholder="{{ __('auth.name_placeholder') }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                {{ __('auth.email_label') }}
            </label>
            <input wire:model="email" id="email" type="email" name="email" required autocomplete="username"
                   placeholder="{{ __('auth.register_email_placeholder') }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                {{ __('auth.password_label') }}
            </label>
            <input wire:model="password" id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="{{ __('auth.password_placeholder') }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                {{ __('auth.confirm_password_label') }}
            </label>
            <input wire:model="password_confirmation" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="{{ __('auth.confirm_password_placeholder') }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        {{-- Submit button --}}
        <button type="submit"
                class="w-full mt-2 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-extrabold text-white bg-brand-600 hover:bg-brand-700 shadow-md hover:shadow-lg hover:-translate-y-0.5 active:scale-95 transition-all duration-200">
            {{ __('auth.btn_submit_register') }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>

        <div class="text-center pt-3 border-t border-slate-100 mt-4">
            <p class="text-xs text-slate-500 font-medium">
                {{ __('auth.already_registered') }}
                <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:text-emerald-900 hover:underline" wire:navigate>
                    {{ __('auth.login_here') }}
                </a>
            </p>
        </div>
    </form>
</div>
