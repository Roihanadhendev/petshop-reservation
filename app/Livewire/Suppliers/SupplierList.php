<?php

namespace App\Livewire\Suppliers;

use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Suppliers')]
class SupplierList extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public ?int $editingId = null;

    // Form fields
    public string $name = '';
    public string $contact_person = '';
    public string $wa_number = '';
    public string $address = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $supplier = Supplier::findOrFail($id);
        $this->editingId = $supplier->id;
        $this->name = $supplier->name;
        $this->contact_person = $supplier->contact_person;
        $this->wa_number = $supplier->wa_number;
        $this->address = $supplier->address ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'wa_number' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
        ]);

        if ($this->editingId) {
            Supplier::findOrFail($this->editingId)->update($validated);
            session()->flash('success', 'Supplier updated successfully.');
        } else {
            Supplier::create($validated);
            session()->flash('success', 'Supplier created successfully.');
        }

        $this->resetForm();
    }

    public function delete(int $id): void
    {
        Supplier::findOrFail($id)->delete();
        session()->flash('success', 'Supplier deleted successfully.');
    }

    public function resetForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->name = '';
        $this->contact_person = '';
        $this->wa_number = '';
        $this->address = '';
        $this->resetValidation();
    }

    public function render(): View
    {
        $suppliers = Supplier::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.suppliers.supplier-list', compact('suppliers'));
    }
}
