<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Customers')]
class CustomerList extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $wa_number = '';
    public string $address = '';
    public bool $is_member = false;

    // Pet Management
    public bool $showPetModal = false;
    public ?int $managingPetCustomerId = null;
    public string $newPetName = '';
    public string $newPetSpecies = 'dog';
    public $customerPets = [];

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
        $customer = Customer::findOrFail($id);
        $this->editingId = $customer->id;
        $this->name = $customer->name;
        $this->wa_number = $customer->wa_number;
        $this->address = $customer->address ?? '';
        $this->is_member = $customer->is_member;
        $this->showForm = true;
    }

    public function openPetManager(int $customerId): void
    {
        $this->managingPetCustomerId = $customerId;
        $this->loadPets();
        $this->showPetModal = true;
    }

    public function loadPets(): void
    {
        if ($this->managingPetCustomerId) {
            $this->customerPets = \App\Models\Pet::where('customer_id', $this->managingPetCustomerId)->get();
        }
    }

    public function savePet(): void
    {
        $this->validate([
            'newPetName' => ['required', 'string', 'max:255'],
            'newPetSpecies' => ['required', 'string', 'max:50'],
        ]);

        \App\Models\Pet::create([
            'customer_id' => $this->managingPetCustomerId,
            'name' => $this->newPetName,
            'species' => $this->newPetSpecies,
        ]);

        $this->newPetName = '';
        $this->newPetSpecies = 'dog';
        $this->loadPets();
        session()->flash('success', 'Pet added successfully.');
    }

    public function deletePet(int $petId): void
    {
        \App\Models\Pet::findOrFail($petId)->delete();
        $this->loadPets();
        session()->flash('success', 'Pet deleted successfully.');
    }

    public function closePetManager(): void
    {
        $this->showPetModal = false;
        $this->managingPetCustomerId = null;
        $this->newPetName = '';
        $this->newPetSpecies = 'dog';
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'wa_number' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'is_member' => ['boolean'],
        ]);

        if ($this->editingId) {
            Customer::findOrFail($this->editingId)->update($validated);
            session()->flash('success', 'Customer updated successfully.');
        } else {
            Customer::create($validated);
            session()->flash('success', 'Customer created successfully.');
        }

        $this->resetForm();
    }

    public function delete(int $id): void
    {
        Customer::findOrFail($id)->delete();
        session()->flash('success', 'Customer deleted successfully.');
    }

    public function resetForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->name = '';
        $this->wa_number = '';
        $this->address = '';
        $this->is_member = false;
        $this->resetValidation();
    }

    public function render(): View
    {
        $customers = Customer::query()
            ->withCount('pets')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.customers.customer-list', compact('customers'));
    }
}
