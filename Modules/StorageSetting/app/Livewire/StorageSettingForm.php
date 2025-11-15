<?php

namespace Modules\StorageSetting\Livewire;

use Livewire\Component;
use Modules\StorageSetting\Models\StorageSetting;

class StorageSettingForm extends Component
{
    public $id;
    public $storage;
    public $storage_id, $name, $key, $secret, $region, $bucket, $endpoint, $driver, $disk, $root_path;
    protected $listeners = ['editStorageSetting' => 'loadStorageSetting'];

    protected $rules = [
        'name' => 'required|string|max:255',
        'key' => 'nullable|string',
        'driver' => 'nullable|string',
        'secret' => 'nullable|string',
        'region' => 'nullable|string|max:255',
        'bucket' => 'nullable|string|max:255',
        'root_path' => 'nullable|string|max:255',
        'endpoint' => 'nullable|string|max:255',
    ];

    public $disks = [
        ['value' => 's3', 'title' => 'Amazon Web Service'],
        ['value' => 'gsc', 'title' => 'Google Cloud Storage'],
        ['value' => 'public', 'title' => 'Local Storage'],
    ];
    public $drivers = [
        ['value' => 's3', 'title' => 'S3'],
        ['value' => 'gsc', 'title' => 'GSC'],
        ['value' => 'local', 'title' => 'Local'],
    ];


    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'key' => $this->key,
            'disk' => $this->disk,
            'secret' => $this->secret,
            'region' => $this->region,
            'bucket' => $this->bucket,
            'endpoint' => $this->endpoint,
            'root_path' => $this->root_path,
            'driver' => $this->driver,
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
        $this->driver = $this->storage->driver;
        $this->root_path = $this->storage->root_path;
        $this->disk = $this->storage->disk;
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
