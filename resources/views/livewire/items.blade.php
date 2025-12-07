<div class="p-6 bg-white border-b border-gray-200">
  @if (session()->has('message'))
    <div 
        x-data="{ show: true }" 
        x-init="setTimeout(() => show = false, 3000)" 
        x-show="show"
        class="mb-4 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3 shadow-md"
        role="alert"
    >
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0a9 9 0 0118 0z"/>
            </svg>
            <p class="font-medium">{{ session('message') }}</p>
        </div>
    </div>
@endif



    <div class="mt-8 text-2xl flex justify-between">
        <div>
            Items</div>
<div class="mr-2">

<x-button wire:click="confirmItemAdd" class="bg-blue-500 hover:bg-blue-700 text-white font-semibold">
    Add New Item
</x-button>




</div>
</div>



    <div class="mt-6 flex justify-between items-center mb-4">
       <input wire:model.live="q" type="search" placeholder="Search by name or price..." class="border p-2 rounded" />

<label class="flex items-center ml-4">
    <input type="checkbox" wire:model.live="active" class="mr-2">
    <span>Active Only?</span>
</label>

    </div>

    <table class="table-auto w-full">
        <thead>
            <tr>
                <th class="px-4 py-2">
 <button wire:click="setSortBy('id')">
                    ID {!! $sortBy === 'id' ? ($sortASC ? '↑' : '↓') : '' !!}
                </button></th>
                <th class="px-4 py-2">
    <button wire:click="setSortBy('name')">
                    Name {!! $sortBy === 'name' ? ($sortASC ? '↑' : '↓') : '' !!}
                </button></th>

                <th class="px-4 py-2">
<button wire:click="setSortBy('price')">
                    Price {!! $sortBy === 'price' ? ($sortASC ? '↑' : '↓') : '' !!}
                </button></th>
                @if(!$active)
                <th class="px-4 py-2">Status</th>
                @endif
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td class="border px-4 py-2">{{ $item->id }}</td>
                    <td class="border px-4 py-2">{{ $item->name }}</td>
                    <td class="border px-4 py-2">{{ number_format($item->price, 2) }}</td>
                    @if(!$active)
                    <td class="border px-4 py-2">{{ $item->status ? 'Active' : 'Not-Active' }}</td>
                    @endif
                    <td class="border px-4 py-2">
<x-button wire:click="confirmItemEdit({{ $item->id }})" class="bg-blue-500 hover:bg-blue-700 text-white font-semibold">
Edit</x-button>


               <x-danger-button wire:click="confirmDeletion({{ $item->id }})" wire:loading.attr="disabled">
   Delete
</x-danger-button>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4">No items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
  <x-dialog-modal wire:model="confirmingItemDeletion">
    <x-slot name="title">
        {{ __('Delete Item') }}
    </x-slot>

    <x-slot name="content">
        {{ __('Are you sure you want to delete this item?') }}
    </x-slot>

    <x-slot name="footer">
        <x-secondary-button wire:click="$set('confirmingItemDeletion', false)" wire:loading.attr="disabled">
            {{ __('Cancel') }}
        </x-secondary-button>

        <x-danger-button class="ms-3" wire:click="deleteItem({{ $confirmingItemDeletion }})" wire:loading.attr="disabled">
            {{ __('Delete') }}
        </x-danger-button>
    </x-slot>
</x-dialog-modal>

<!--add -->
<x-dialog-modal wire:model="confirmingItemAdd">
    <x-slot name="title">
    {{ isset($item['id']) ? 'Edit Item' : 'Add Item' }}
</x-slot>

    <x-slot name="content">
        <div class="col-span-6 sm:col-span-4 mt-4">
            <x-label for="name" value="{{ __('Name') }}" />
            <x-input id="name" type="text" class="mt-1 block w-full" wire:model="item.name" />
            <x-input-error for="item.name" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4 mt-4">
            <x-label for="price" value="{{ __('Price') }}" />
            <x-input id="price" type="number" class="mt-1 block w-full" wire:model="item.price" />
            <x-input-error for="item.price" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4 mt-4">
            <label class="flex items-center">
                <input type="checkbox" wire:model.defer="item.status" class="form-checkbox"/>
                <span class="ml-2 text-sm text-gray-600">Active</span>
            </label>
        </div>
    </x-slot>

    <x-slot name="footer">
        <x-secondary-button wire:click="$set('confirmingItemAdd', false)" wire:loading.attr="disabled">
            {{ __('Cancel') }}
        </x-secondary-button>

        <x-danger-button class="ms-3" wire:click="saveItem()" wire:loading.attr="disabled">
            {{ __('Save') }}
        </x-danger-button>
    </x-slot>
</x-dialog-modal>

<!-- edit -->
  
   


</div>
