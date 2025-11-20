<?php

namespace Modules\Contact\Livewire;

use App\Models\ContactUs;
use Livewire\Component;
use Livewire\WithPagination;

class ContactManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public $search = '';
    public $perPage = 10;

    // When search input updates, reset to page 1
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // When perPage dropdown changes, reset to page 1
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public $columns = [
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'email', 'title' => 'Email'],
        ['field' => 'phone', 'title' => 'Phone'],
        ['field' => 'subject', 'title' => 'Subject'],
        // ['field' => 'message', 'title' => 'Message'],
    ];

    /**
     * Delete a contact record.
     */
    public function destroy($id)
    {
        ContactUs::where('id', $id)->delete();

        session()->flash('success', 'Contact entry deleted successfully.');

        // Reset pagination to handle empty page issues
        $this->resetPage();
    }

    /**
     * Render the contact list view.
     */
    public function render()
    {
        $data = ContactUs::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('subject', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('contact::livewire.contact-manager', compact('data'));
    }
}
