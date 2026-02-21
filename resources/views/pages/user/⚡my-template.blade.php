<?php

use Livewire\Component;
use App\Models\Item;
use App\Models\Order ;

new class extends Component
{
    //
    public array $breadcrumbs = [];
    public array $items = [];
    public function mount(){
        $this->breadcrumbs = [
        ['label' => 'Home', 'link' => '/templates'],
        ['label' => 'My Templates'],];
        $this->items = Order::where('user_id', auth()->id())
        ->where('status', 'completed')
        ->with(['item', 'serialOrders'])
        ->get()
        ->map(function($order){
            return [
                'id' => $order->item->id,
                'name' => $order->item->name,
                'price' => $order->item->price,
                'image_path' => $order->item->image_path,
                'item_path' => $order->item->item_path,
                'purchased_at' => $order->created_at->format('Y-m-d '),
                'license_key' => $order->serialOrders->first()->serial_number ?? 'N/A',
            ];
        })->toArray();
    }
    public function render()
    {
        return $this->view()
            ->layout('layouts::user', ['title' => 'My Templates']);
    }
};
?>
<div class="flex flex-col justify-start items-center h-screen">
    <div class="w-6xl">
           <x-breadcrumbs :items="$breadcrumbs" />
        <h1 class="font-bold text-xl my-2 mb-4">My Templates</h1>
          <!-- Card List -->
  <div class="space-y-4">
    @foreach ($items as $item)
        @livewire('my-template-card', ['item' => $item], key('my-template-card-' . $loop->index))
        
    @endforeach
    
   
  </div>

        {{-- The only way to do great work is to love what you do. - Steve Jobs --}}
    </div>
</div>