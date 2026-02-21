<?php

use Livewire\Component;

new class extends Component
{
    public $item;
    public $isOpenModal = false;
    public $isOpenModalLicense = false;

    public $license_key;

    public function mount($item){
        $this->item = $item;
    }

    public function handleDownload(){
        $this->validate([
            'license_key' => 'required|string|size:24',
        ]);
        if ($this->license_key === $this->item['license_key']) {
            // License key is valid, proceed with download
            return Storage::download($this->item['item_path']);
        } else {
            // Invalid license key
            $this->addError('license_key', 'Invalid license key. Please try again.');
        }

    }
};
?>

<div class="flex items-center p-4 gap-4 border rounded-xl hover:shadow transition">
    <img src="{{ Storage::url($item['image_path']) }}" alt="Template Preview"  class="h-20 w-20 rounded-lg object-cover border"/>
    <div class="flex-1">
        <h3 class="font-bold text-lg">{{ $item['name'] }}</h3>
        <div class="text-sm text-gray-600 mt-1 flex gap-x-6">
            <span>Price: Rp {{ $item['price'] }}</span>
            <span>Purchased: {{ $item['purchased_at'] }}</span>
            <span>Status: <span class="text-green-600 font-medium">Active</span></span>
        </div>

    </div>
    <div >
        <x-modal wire:model="isOpenModal" title="Download {{ $item['name'] }}" subtitle="License Verification" >
            <p class="mb-2">Please enter your license key to verify ownership before downloading this template. </p>
    <x-form no-separator wire:submit.prevent="handleDownload">
        <x-input wire:model="license_key" icon="o-key" placeholder="Insert 20 digits license key" />

        {{-- Notice we are using now the `actions` slot from `x-form`, not from modal --}}
        <x-slot:actions>
            <x-button label="Cancel" @click="$wire.isOpenModal = false" />
            <x-button label="Confirm" class="btn-primary" type="submit" />
        </x-slot:actions>
    </x-form>
</x-modal>


        <x-modal wire:model="isOpenModalLicense" title="License Key" subtitle="{{ $item['name'] }}" >
            <p class="my-2">{{ $item['license_key'] }} </p>
            <p>This license key will be required
to verify before download.</p>
        <x-slot:actions>
            <x-button label="Close" @click="$wire.isOpenModalLicense = false" />
        </x-slot:actions>
</x-modal>

    <div class="space-x-2">
        <x-button
         label="Download"
          @click="$wire.isOpenModal = true"
          class="px-4 py-2 text-sm bg-black text-white rounded-lg hover:bg-gray-800"
        />
               <x-button
               @click="$wire.isOpenModalLicense = true"
         label="View License"
          class="px-4 py-2 text-sm  rounded-lg "
        />
        </div>
    </div>
    {{-- The whole future lies in uncertainty: live immediately. - Seneca --}}
</div>