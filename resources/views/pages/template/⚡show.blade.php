<?php

use Livewire\Component;
use App\Models\Item;

new class extends Component
{
    public $item;
    public $id;
    public array $featuredTemplates = [];
    public array $otherTemplates = [];
    public array $breadcrumbs = [];
    public array $slides = [];
    public function mount($id){
        $this->id = $id;
        $this->item = Item::find($this->id);
        $this->breadcrumbs = [
        ['label' => 'Home'],
        ['label' => 'Templates', 'link' => '/templates'],
        ['label' => $this->item->name],
        ];
        $this->slides = [
            ['image' => Storage::url($this->item->image_path),],
            ['image' => Storage::url($this->item->image_path),],
            ['image' => Storage::url($this->item->image_path),],
            ['image' => Storage::url($this->item->image_path),],
          
        ];

        $this->featuredTemplates = Item::select(
            'id',
            'name',
            'description',
            'price',
            'image_path'
        )->get()->toArray();
        $this->otherTemplates = Item::select(
            'id',
            'name',
            'description',
            'price',
            'image_path'
            )->get()->toArray();
        }
        public function render (){
     return $this->view()
            ->layout('layouts::user', ['title' => 'Template Details']);
    }
};
?>

<div class=" flex flex-col justify-center items-center" >
    <div class="w-6xl">    
    <x-breadcrumbs :items="$breadcrumbs" />

    {{-- We must ship. - Taylor Otwell --}}
    
    <div class="flex gap-4 mt-5 "> 
        <div class="flex w-full h-96  p-6 rounded-lg shadow gap-6 ">
            <div class="w-7/12 ">
                <img src="{{ Storage::url($this->item->image_path) }}" class="rounded w-full h-full object-cover" alt="">
                {{-- <x-carousel class="object-cover  w-full" :slides="$slides" without-indicators /> --}}
            </div>
            <div class="w-5/12 relative">
            <h2 class="font-bold text-lg">{{ $item->name }}</h2>
            <p class="my-1 text-2xl font-semibold">Rp {{ $item->price }}</p>    
                <p class="">{{ $item->description }}</p>
                @livewire('dialog-checkout', ['item' => $item], key('dialog-checkout-'.$item->id))
            </div>

        </div>
      
        </div>
        <div class="mt-8 mb-6">
            <h2 class="text-xl font-bold mb-2">Template Lainnya</h2>
            <div class="grid grid-cols-5 gap-6 ">
             
          @foreach ($featuredTemplates as $item)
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
        @livewire(
                'item-card',
                [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image_path' => $item['image_path'],
                    'price' => $item['price']
                ],
                key('item-1' )
            )
        
        
        
            </div>
        </div>
    
</div>
</div>