<?php

use Livewire\Component;
use App\Models\Order;
use App\Models\Item;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;
    public bool $isOpen = false;
    public $item;
    public $file;

    public function mount($item){
        $this->item = $item;
        
        // Auto-buka modal jika dari redirect login (ada query param checkout)
        if (request()->query('checkout') === 'true') {
            $this->isOpen = true;
        }
    }

    public function save(){
        $this->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Store the uploaded file
        $filePath = $this->file->store('payment_receipts', 'public');
        $item = Item::find($this->item->id);
        // Create a new order record
        Order::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'payment_receipt_path' => $filePath,
            'total_price' => $item->price,
            'status' => 'pending',
        ]);

        
        $this->isOpen = false;

        return redirect()->route('template')->with('success', 'Order placed successfully!');
    }

    public function handleBuyNow()
    {
        if (!auth()->check()) {
            // Simpan intended URL dengan query param checkout=true
            session(['url.intended' => route('template.show', ['id' => $this->item->id]) . '?checkout=true']);
            $this->redirect(route('login'), navigate: true);
            return;
        }
        $this->isOpen = true;
    }
};
?>

<div>
    <x-modal   wire:model="isOpen" title="Order Confirmation" class="backdrop-blur " persistent>
    <x-form no-separator wire:submit.prevent="save">
        <div class=" flex gap-10">
        <div class="h-40 w-1/2 object-cover">
            <img src="{{ Storage::url($this->item->image_path) }}" alt="">
        </div>
        <div >
            <h2 class="font-bold text">{{ $this->item->name }}</h2>
            <p class="my-1 text-xl font-semibold">Rp {{ $this->item->price }}</p>    
            <p><span class="font-bold">Bank Name:</span> ABC Bank</p>
            <p><span class="font-bold">Payment Account Number:</span> 1234567890</p>
            <p class="mt-3">
                Please upload your payment receipt to confirm your purchase of this template. 
            </p>
            
              <x-file wire:model="file" label="Payment Receipt" wire:model="file" />
            </div>
        </div>
        
        <x-slot:actions>
            <x-button label="Cancel" @click="$wire.isOpen = false" />
              <x-button label="Confirm" class="btn-primary" type="submit" />
        </x-slot:actions>
    </x-form>
</x-modal>
    <x-button class="btn-primary mt-5 absolute start-0 end-0 bottom-0" label="Buy Now" @click=" $wire.handleBuyNow()" />
</div>