<?php

use Livewire\Component;
use App\Models\User;

new class extends Component
{
    public array $headers = [
        ['key' => 'index', 'label' => '#'],
        ['key' => 'name', 'label' => 'Nama'],
        ['key' => 'email', 'label' => 'Email'],
        ['key' => 'action', 'label' => 'Aksi'],
];
    public array $items = [];
    public bool $isShowModal = false;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public function openModal()
    {
        $this->isShowModal = true;
    }

    public function closeModal()
    {
        $this->isShowModal = false;
    }

    public function mount(){
        $this->items = \App\Models\User::role('admin')->select(
            'id',
            'name',
            'email'
            )->get()
            ->map(function( $user, $index){
                return [
                    'index' => $index + 1,
                    'name' => $user->name,
                    'email' => $user->email,
            ];
            })
            ->toArray();
    }
    
    public function render()
    {
        return $this->view()
            ->layout('layouts::owner', ['title' => 'Admin Dashboard']);
    }
    
    public function save(){
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);
        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            ])->assignRole('admin');
            $this->closeModal();
            $this->reset(['name', 'email', 'password']);
        }
    };
        ?>

<div>
    <x-modal wire:model="isShowModal" title="Tambah Admin Baru" >
        <x-form wire:submit.prevent="save">
            <x-input label="Nama" wire:model.defer="name" class="mb-3" />
            <x-input label="Email" wire:model.defer="email" class="mb-3" />
            <x-input label="Password" type="password" wire:model.defer="password" class="mb-3" />
            <x-slot:actions>
                <x-button label="Batal" class="mr-2" wire:click="closeModal" />
                <x-button label="Simpan" class="btn-primary" type="submit" />
            </x-slot:actions>
        </x-form>
    </x-modal>
    <x-button label="Tambah Admin" class="btn-primary" wire:click="openModal"></x-button>
    {{-- {{ $items[ }} --}}
    <x-table :headers="$headers" :rows="$items">
        @scope('cell_action', $item)
    <div class="flex gap-2">
        <x-button label="Edit" class="btn-primary"></x-button>
        <x-button label="Hapus" class="btn-error"></x-button>
    </div>
    @endscope()

    </x-table>
    
</div>