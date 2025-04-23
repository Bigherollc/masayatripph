<?php

namespace Modules\MasayaPoints\Livewire;

use Livewire\Component;
use Modules\MasayaPoints\Models\EmailTemplateField;

class EmailTemplateFields extends Component
{
    public $fields = [];
    public $showShortcodes = false;

    protected $rules = [
        'fields.*.field_name' => 'required|string|max:255',
        'fields.*.default_value' => 'nullable|string'
    ];

    public function mount()
    {
        // Load existing fields from database
        $this->fields = EmailTemplateField::all()->toArray();

        // If no fields exist, initialize with a default repeater
        if (empty($this->fields)) {
            $this->fields[] = [
                'field_name' => '',
                'default_value' => '',
            ];
        }
    }

    public function addField()
    {
        $this->fields[] = [
            'field_name' => '',
            'default_value' => '',
        ];
    }

    public function removeField($index)
    {
        // Delete from DB if exists
        if (isset($this->fields[$index]['id'])) {
            EmailTemplateField::destroy($this->fields[$index]['id']);
        }
        // Remove from array
        unset($this->fields[$index]);
        $this->fields = array_values($this->fields); // Reindex array
    }

    public function save()
    {
        // Validate fields
        $this->validate();

        // Check for duplicate field names in the current input
        $fieldNames = array_column($this->fields, 'field_name');
        if (count($fieldNames) !== count(array_unique($fieldNames))) {
            session()->flash('message', 'Duplicate field names are not allowed.');
            return;
        }

        // Save/update all fields
        foreach ($this->fields as $field) {
            EmailTemplateField::updateOrCreate(
                ['id' => $field['id'] ?? null],
                $field
            );
        }

        session()->flash('message', 'Fields saved successfully!');
    }

    public function render()
    {
        return view('masayapoints::livewire.email-template-fields');
    }
}
