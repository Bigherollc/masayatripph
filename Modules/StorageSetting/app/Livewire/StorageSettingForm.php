<?php

namespace Modules\StorageSetting\Livewire;

use Livewire\Component;
use Modules\StorageSetting\Models\StorageSetting;

class StorageSettingForm extends Component
{
    public $id;
    public $storage;
    public $storage_id, $name, $key, $secret, $region, $bucket, $endpoint;
    protected $listeners = ['editStorageSetting' => 'loadStorageSetting'];

    protected $rules = [
        'name' => 'required|string|max:255',
        'key' => 'required|string',
        'secret' => 'required|string',
        'region' => 'nullable|string|max:255',
        'bucket' => 'required|string|max:255',
        'endpoint' => 'nullable|url',
    ];


    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'key' => $this->key,
            'secret' => $this->secret,
            'region' => $this->region,
            'bucket' => $this->bucket,
            'endpoint' => $this->endpoint,
        ];

        if ($this->storage) {
            $this->storage->update($data);
        } else {
            StorageSetting::create($data);
        }


        $this->dispatch('storageSettingUpdated');

        session()->flash('message', 'Storage setting saved successfully.');
        $this->reset();
    }

    public function loadStorageSetting($id)
    {
        $this->storage = StorageSetting::findOrFail($id);
        $this->id = $this->storage->id;
        $this->name = $this->storage->name;
        $this->key = $this->storage->key;
        $this->secret = $this->storage->secret;
        $this->region = $this->storage->region;
        $this->bucket = $this->storage->bucket;
        $this->endpoint = $this->storage->endpoint;
    }

    public function clear()
    {
        $this->reset();
    }

    public function render()
    {
        return view('storagesetting::livewire.admin.storage-setting.storage-setting-form');
    }


}
