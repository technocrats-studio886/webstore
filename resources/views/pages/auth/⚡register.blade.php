<?php
use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Mail\MagicLinkMail;

new class extends Component{

    public string $name = '';
    public string $email = '';

    public function render (){
     return $this->view()
            ->layout('layouts::auth', ['title' => 'Register']);
    }
    

    public function handleRegister (){
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => '',
        ]);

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
    }

};
?>
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-form wire:submit.prevent="handleRegister" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <x-input
                wire:model="name"
                :label="__('Name')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Full name')"
            />

            <!-- Email Address -->
            <x-input
                wire:model="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <div class="flex items-center justify-end">
                <x-button type="submit"  class="w-full btn-primary" data-test="register-user-button">
                    {{ __('Create account') }}
                </x-button>
            </div>
        </x-form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <x-button class="btn-ghost" :href="route('login')" wire:navigate>{{ __('Log in') }}</x-button>
        </div>
    </div>
