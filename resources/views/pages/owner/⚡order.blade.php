<?php

use Livewire\Component;
use App\Models\Order;
use App\Models\SerialOrder;
use Mary\Traits\Toast;

new class extends Component
{
    use Toast;
    public array $headers = [
        ['key' => 'id', 'label' => '#'],
        ['key' => 'item_name', 'label' => 'Template Name'],
        ['key' => 'user_name', 'label' => 'Customer Name'],
        ['key' => 'total_price', 'label' => 'Total Price'],
        ['key' => 'status', 'label' => 'Status'],
        ['key' => 'created_at', 'label' => 'Order Date'],
        ['key' => 'action', 'label'=> 'Action']      // <-- nested attributes
    ];

    public bool $isOpenModalApprove = false;
    public bool $isOpenModalReject = false;

    public array $orders = [];

    public function mount(){
        $this->loadOrders();
    }
        public function loadOrders()
{
    $this->orders = Order::with(['item', 'user'])
        ->get()
        ->map(function ($order) {
            return [
                'id' => $order->id,
                'item_name' => $order->item->name,
                'user_name' => $order->user->name,
                'total_price' => $order->total_price,
                'status' => $order->status,
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
            ];
        })
        ->toArray();
}

    //
    public function approveOrder($orderId){
        $order = Order::find($orderId);
        if ($order) {
            $order->status = 'completed';
            $order->save();
            do {
            $serial = SerialOrder::generateSerialNumber('EXCL');
            } while (SerialOrder::where('serial_number', $serial)->exists());
            SerialOrder::create([
                'order_id' => $order->id,
                'serial_number' => $serial,
            ]);
        }
        $this->isOpenModalApprove = false;
        $this->success('Order approved successfully.');
        $this->loadOrders();
    }

    public function rejectOrder($orderId){
        $order = Order::find($orderId);
        if ($order) {
            $order->status = 'rejected';
            $order->save();
        }
        $this->isOpenModalReject = false;
        $this->success('Order rejected successfully.');
        $this->loadOrders();
    }
    

    public function render()
    {
        return $this->view()
            ->layout('layouts::owner', ['title' => 'Order Template']);
    }
};
?>

<div>
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'link' => '/admin/dashboard'],
        ['label' => 'Orders'],
        ]" />
    <h1 class="text-xl font-bold mt-5 mb-2">Orders Management</h1>
    <x-table :headers="$headers" :rows="$orders">
        @scope('cell_status', $order)
        
            @if ($order['status'] === 'pending')
            <x-badge :value="ucfirst($order['status'])" class="badge-soft" />
            @elseif ($order['status'] === 'completed')
            <x-badge :value="ucfirst($order['status'])" class="badge-soft bg-green-500 text-white" />
            @elseif ($order['status'] === 'canceled')
            <x-badge :value="ucfirst($order['status'])" class="badge-soft bg-indigo-500 text-white" />
            @elseif( $order['status'] === 'rejected')
            <x-badge :value="ucfirst($order['status'])" class="badge-soft bg-red-500 text-white" />
            @endif
        
        @endscope
        @scope('cell_action', $order)
        @if ($order['status'] === 'pending')
            <div class="flex gap-3">
                <div>
                    <x-modal wire:model="isOpenModalApprove" title="Approve Order">
    <x-form no-separator wire:submit.prevent="approveOrder({{ $order['id'] }})">
        <p>Are you sure you want to approve this order? Your action cannot be undone.</p>
        {{-- Notice we are using now the `actions` slot from `x-form`, not from modal --}}
        <x-slot:actions>
            <x-button label="Cancel" @click="$wire.isOpenModalApprove = false" />
            <x-button label="Confirm" class="btn-primary" type="submit" />
        </x-slot:actions>
    </x-form>
</x-modal>

<x-button label="Approve" class="btn-sm btn-primary" @click="$wire.isOpenModalApprove = true" />

                </div>
                <div>
                    <x-modal wire:model="isOpenModalReject" title="Reject Order">
    <x-form no-separator wire:submit.prevent="rejectOrder({{ $order['id'] }})">
        <p>Are you sure you want to reject this order? Your action cannot be undone.
        <x-slot:actions>
            <x-button label="Cancel" @click="$wire.isOpenModalReject = false" />
            <x-button label="Confirm" class="btn-primary" type="submit" />
        </x-slot:actions>
    </x-form>
</x-modal>

<x-button label="Reject" class="btn-sm btn-error"  @click="$wire.isOpenModalReject = true" />

                </div>
            </div> 
        @else
          <div class="flex gap-3">
            <x-badge :value="ucfirst('No Action Available')" class="badge-soft" />
            </div>  
        @endif
           
        @endscope
        <x-slot name="empty">
            <div class="py-6 text-center text-gray-500">
                No orders found.
            </div>
        </x-slot>
    </x-table>

    {{-- Do what you can, with what you have, where you are. - Theodore Roosevelt --}}
</div>