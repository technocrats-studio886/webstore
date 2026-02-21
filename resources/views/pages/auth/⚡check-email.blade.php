<?php

use Livewire\Component;

new class extends Component
{
    //
    public function render()
    {
        return $this->view()
            ->layout('layouts::auth', ['title' => 'Check Your Email']);
    }
};
?>

        <div class="max-w-md mx-auto text-center space-y-4">
        <h1 class="text-xl font-semibold">
            Check your email
        </h1>

        <p class="text-gray-600">
            We’ve sent you a secure sign-in link.
            The link will expire in 10 minutes.
        </p>

        @if (session('status'))
            <p class="text-green-600 text-sm">
                {{ session('status') }}
            </p>
        @endif

        <a href="{{ route('login') }}"
           class="text-sm underline">
            Back to login
        </a>
    </div>
    {{-- You must be the change you wish to see in the world. - Mahatma Gandhi --}}
