<?php

use Livewire\Component;
use App\Models\Item;

new class extends Component
{
    //

    public array $items = [];
    public array $breadcrumbs = [];

    public function render()
    {
        return $this->view()
            ->layout('layouts::user', ['title' => 'Template Management']);
    }

    public function mount(){
          $this->items = Item::select(
            'id',
            'name',
            'description',
            'price',
            'item_path',
            'image_path'
            )->get()->toArray();

            $this->breadcrumbs = [
        ['label' => 'Home', 'link' => '/'],
        ['label' => 'Templates'],
        
        ];
    }
};
?>

<div class="flex flex-col justify-center items-center">
    <div class="w-6xl">
            <x-breadcrumbs :items="$breadcrumbs" />
    <h1 class="text-xl font-bold mb-5 mt-5">Explore All Template You Need</h1>
    <div class="grid grid-cols-4 gap-6">
        @foreach ($items as $item)
            @livewire(
                'item-card',
                [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image_path' => $item['image_path'],
                    'price' => $item['price']
                ],
                key('item-' . $loop->index)
            )
            @livewire(
                'item-card',
                [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image_path' => $item['image_path'],
                    'price' => $item['price']
                ],
                key('item-' . $loop->index)
            )
            @livewire(
                'item-card',
                [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image_path' => $item['image_path'],
                    'price' => $item['price']
                ],
                key('item-' . $loop->index)
            )
            @livewire(
                'item-card',
                [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image_path' => $item['image_path'],
                    'price' => $item['price']
                ],
                key('item-' . $loop->index)
            )
            @livewire(
                'item-card',
                [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image_path' => $item['image_path'],
                    'price' => $item['price']
                ],
                key('item-' . $loop->index)
            )
        @endforeach
    </div>
    
</div>
</div>