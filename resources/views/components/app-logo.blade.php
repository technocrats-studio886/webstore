@props([
    'sidebar' => false,
])

<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <div class="flex aspect-square size-8 items-center justify-center rounded-md bg-primary text-primary-content">
        <x-app-logo-icon class="size-5 fill-current" />
    </div>
    <span class="text-lg font-semibold">Laravel Starter Kit</span>
</div>
