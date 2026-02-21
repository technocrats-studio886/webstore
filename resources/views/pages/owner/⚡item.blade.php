<?php

use Livewire\Component;
use App\Models\Item;
use Livewire\WithFileUploads; 
use Mary\Traits\Toast;

new class extends Component
{
    use WithFileUploads;
    use Toast;
   public bool $isShowModal = false;
   public array $headers = [
        ['key' => 'id', 'label' => '#'],
        ['key' => 'name', 'label' => 'Nama'],
        ['key' => 'description', 'label' => 'Deskripsi'],
        ['key' => 'price', 'label' => 'Harga'],
        ['key' => 'image_path', 'label' => 'Gambar'] ,
        ['key' => 'action', 'label'=> 'Action']      // <-- nested attributes 
    ];
    
    public string $name = '';
    public string $description = '';
    public int $price = 0;
    public $item_file;
    public $image;
    public array $breadcrumbs = [];
    
    public array $items = [];

    public function render()
    {
        return $this->view()
            ->layout('layouts::owner ',['titile' => 'Item Management']); 
    }

    public function mount(){
      $this->loadItems();
             $this->breadcrumbs = [
        ['label' => 'Home', 'link' => '/admin/dashboard'],
        ['label' => 'Templates'],
        
        ];
    }
    public function loadItems(){
        $this->items = Item::select(
            'id',
            'name',
            'description',
            'price',
            'item_path',
            'image_path'
            )->get()
            ->map(function($item){
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'description' => $item->description,
                    'price' => $item->price,
                    'item_path' => $item->item_path,
                    'image_path' => Storage::url($item->image_path),

            ];
            })->toArray();
    }

    public function openModal()
    {
        $this->isShowModal = true;
    }

    public function closeModal()
    {
        $this->isShowModal = false;
    }

    public function save (){
        $this->validate([
            'name' => 'required|min:3',
            'description' => 'required',
            'price' => 'required|numeric',
            'item_file' => 'required|file',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;

    if ($this->image) {   
    $imagePath = $this->image->store('items', 'public');
    }
    if ($this->item_file) {
    $itemFilePath = $this->item_file->store('item_files', 'public');
    }

    Item::create([
        'name' => $this->name,
        'description' => $this->description,
        'price' => $this->price,
        'discount_price'=> $this->price,
        'file_type' => "excel",
        'item_path' => $itemFilePath,
        'image_path' => $imagePath,
    ]);

    $this->closeModal();
    $this->reset(['name', 'description', 'price', 'item_file', 'image']);
    $this->success('Item added successfully.');
    $this->loadItems();
    }
    public function handleDownload($id){
        
        $item = Item::find($id);
        if ($item) {
            return response()->download(storage_path('app/public/' . $item->item_path));
        }
        $this->error('Item not found.');
    
    }
};
?>

<div>
    <x-breadcrumbs :items="$breadcrumbs" />
    <h1 class="mt-5 mb-2 font-bold text-xl">Items Management</h1>
    <x-modal wire:model="isShowModal" title="Tambah Item" >
        <x-form wire:submit.prevent="save">
            <x-input label="Nama" wire:model.defer="name" />
            <x-textarea label="Deskripsi" wire:model.defer="description" />
            <x-input label="Harga" type="number" wire:model.defer="price" />
            <x-file label="File Item" wire:model.defer="item_file" />
            <x-file label="Gambar" wire:model="image" />
    
            {{-- Notice we are using now the `actions` slot from `x-form`, not from modal --}}
            <x-slot:actions>
                <x-button
                label="Cancel"
                wire:click="closeModal"
                type="button"
            />
            <x-button
                label="Confirm"
                class="btn-primary"
                type="submit"
            />
            </x-slot:actions>
        </x-form>
    </x-modal>
    
    <x-button label="Tambah" class="btn-primary mt-3 mb-2" @click="$wire.isShowModal = true"  />
    <x-table :headers="$headers" :rows="$items">

    @scope('cell_image_path', $item)
    <img 
        src="{{ $item['image_path'] }}"
        class="w-40 h-40 rounded object-cover ">
    @endscope
    @scope('cell_action', $item)
    <div class="flex gap-2">
        <x-button label="Download" class="btn-info" wire:click="handleDownload({{ $item['id'] }})"></x-button>
        <x-button label="Edit" class="btn-primary"></x-button>
        <x-button label="Hapus" class="btn-error"></x-button>
    </div>
    @endscope()
</x-table>
</div>