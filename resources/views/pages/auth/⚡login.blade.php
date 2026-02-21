<?php

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Mail\MagicLinkMail;

new class extends Component{
    public string $email = '';
    public function render (){
     return $this->view()
            ->layout('layouts::auth', ['title' => 'Login']);
    }

    public function handleLogin (){
        $this->validate([
            'email' => 'required|string|email|max:255',
        ]);

        $user = User::where('email', $this->email)->first();
        if (!$user) {
            $this->addError('email', 'No account found with this email address.');
            return;
        }

        $intendedUrl = session('url.intended');        
        $params = ['user' => $user->id];
        
        if ($intendedUrl) {
            $params['intended'] = $intendedUrl;
        }
        
        $url = URL::temporarySignedRoute(
            'magic.login',
            now()->addMinutes(10),
            $params
        );
        
        Mail::to($this->email)->send(new MagicLinkMail($url));
        
        // UX feedback
        session()->flash(
            'status',
            'Check your email to continue.'
        );

        return redirect()->route('auth.check-email');
        // Logic for handling login (e.g., sending magic link)
    }
};
?>
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Log in to your account')" :description="__('Enter your email and password below to log in')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-form wire:submit.prevent="handleLogin" class="flex flex-col gap-6">
            @csrf
            <!-- Email Address -->
            <x-input
                wire:model="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />


            <div class="flex items-center justify-end">
                <x-button type="submit" class="w-full btn-primary" data-test="login-button">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </x-form>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
                <span>{{ __('Or want try another option?') }}</span>
                <div class="flex mt-3 ">
                    <div class="w-1/2">

                        <a href="{{ route('auth.google.redirect') }}" >
                            <x-button
                            :label="__('Log in with Google')"
                            class=" btn-outline "
                            >
                        </x-button>
                    </a>
                </div>
                    <x-button class="btn-outline w-1/2" :href="route('register')" wire:navigate>{{ __('Sign up') }}</x-button>
                </div>
            </div>
        @endif
    </div>

