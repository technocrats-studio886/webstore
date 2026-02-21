<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" >
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-base-100">
      

            <x-nav sticky class="lg:hidden">
        <x-slot:brand>
            <div class="ml-5 pt-5">App</div>
        </x-slot:brand>
        <x-slot:actions>
            <label for="main-drawer" class="lg:hidden mr-3">
                <x-icon name="o-bars-3" class="cursor-pointer" />
            </label>
        </x-slot:actions>
    </x-nav>
    

    {{-- MAIN --}}
    <x-header title="Webstore"  class="py-4 px-10 h-10" >
    <x-slot:middle class="justify-end!">
        <x-input icon="o-bolt" placeholder="Search..." />
    </x-slot:middle>
    <x-slot:actions>
        
        <x-button label="My Templates" link="{{ route('user.my-template') }}" class="btn-ghost" />
            @if (auth()->user())
            <form method="POST" action="{{ route('logout') }}">
              @csrf
<x-button
  label="Logout"
  class="btn-ghost text-error"
  onclick="event.preventDefault(); this.closest('form').submit();"
/>
</form>
                
            @endif
    </x-slot:actions>
</x-header>

    <x-main full-width>
     
        {{-- The `$slot` goes here --}}
        <x-slot:content class="bg-slate-100">
            {{ $slot }}
        </x-slot:content>
    </x-main>

    {{-- Toast --}}
    <x-toast />

    </body>
</html>
