<?php

use Livewire\Component;

new class extends Component
{
    public $id;
    public $name;
    public $description;
    public $price;
    public $discound_price;
    public $image_path;
    public $item_path;

  
};
?>

<div class="max-w-xl cursor-pointer rounded-lg bg-white  " onclick="window.location='{{ route('template.show', $id) }}'">
    <img class="rounded-t-lg object-cover h-60 w-full" src="{{ Storage::url($image_path) }}" alt="Ini gambar">
    <div class="flex justify-between  p-4 items-center">
        <div>
            <p>{{$name}}</p>
            <p class="font-bold text-lg">Rp {{$price}}</p>
            <p class="text-sm text-gray-500">100 terjual</p>
        </div>
    </div>
</div>