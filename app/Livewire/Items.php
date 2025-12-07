<?php

namespace App\Livewire;

use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class Items extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $q = '';
    public $active;
    public $sortBy = 'id';
    public $sortASC = true;
    public $item;

    // ✅ renamed property
    public $confirmingItemDeletion = false;
    public $confirmingItemAdd = false;
     public $confirmingItemEdit = false;


    protected $queryString = [
        'q' => ['except' => ''],
        'active' => ['except' => false],
        'sortBy' => ['except' => 'id'],
        'sortASC' => ['except' => true],
    ];
    protected $rules =[
        'item.name'=>'required|string|min:4',
'item.price'=>'required|numeric|between:1,100',
        'item.status'=>'boolean'


    ];

    public function updatingQ() { $this->resetPage(); }
    public function updatingActive() { $this->resetPage(); }

    public function setSortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortASC = !$this->sortASC;
        } else {
            $this->sortBy = $field;
            $this->sortASC = true;
        }
        $this->resetPage();
    }

    // ✅ method renamed to avoid conflict
    public function confirmDeletion($id)
    {
        $this->confirmingItemDeletion = $id;
    }

    public function deleteItem($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        $this->confirmingItemDeletion = false;
                session()->flash('message','Item deleted success');

    }

public function confirmItemAdd()
{
    $this->item = [   // <-- always start fresh
        'name' => '',
        'price' => '',
        'status' => false,
    ];
    $this->confirmingItemAdd = true;
}

public function confirmItemEdit(Item $item)
{
    $this->item = $item->toArray(); // convert model to array for wire:model binding
    $this->confirmingItemAdd = true;
}

public function saveItem()
{
    $this->validate();

    if (isset($this->item['id'])) {
        // $this->item->save();
        session()->flash('message','Item saved success');
        // Editing
        $item = Item::findOrFail($this->item['id']);
        $item->update([
            'name' => $this->item['name'],
            'price' => $this->item['price'],
            'status' => $this->item['status'] ?? 0,
        ]);
    } else {
        // Adding
        auth()->user()->items()->create([
            'name' => $this->item['name'],
            'price' => $this->item['price'],
            'status' => $this->item['status'] ?? 0,
        ]);
                session()->flash('message','Item added success');


    }

    $this->confirmingItemAdd = false;
}




    public function render()
    {
        $query = Item::query()
            ->when($this->q, fn($builder) => $builder->where(fn($q) =>
                $q->where('name', 'like', '%'.$this->q.'%')
                  ->orWhere('price', 'like', '%'.$this->q.'%')
            ))
            ->when($this->active, fn($builder) => $builder->where('status', 1))
            ->orderBy($this->sortBy, $this->sortASC ? 'ASC' : 'DESC');

        $items = $query->paginate(10);

        return view('livewire.items', compact('items'));
    }
}
