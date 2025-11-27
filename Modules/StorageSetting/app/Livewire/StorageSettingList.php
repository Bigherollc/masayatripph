<?php

namespace Modules\StorageSetting\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\StorageSetting\Models\StorageSetting;

class StorageSettingList extends Component
{

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'driver', 'title' => 'Driver'],
        ['field' => 'bucket', 'title' => 'Bucket'],
        ['field' => 'region', 'title' => 'Region'],
        ['field' => 'endpoint', 'title' => 'Endpoint'],
    ];

    protected $listeners = ['storageSettingUpdated' => 'reloadList'];


    public function reloadList()
    {

    }
    public function editStorage($id)
    {
       $this->dispatch('editStorageSetting',$id);
    }
    public function render()
    {
        $data = StorageSetting::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
        ->orderBy('name', 'ASC')->paginate(10);
        return view('storagesetting::livewire.admin.storage-setting.storage-setting-list',['data'=>$data]);
    }

    public function toggleActive($id)
    {
        $storage = StorageSetting::find($id);

        if ($storage) {
            $storage->active = !$storage->active;
            $storage->save();
        }
    }
    public function toggleDefault($id)
    {
        // Reset all other storage settings to not be default
        StorageSetting::where('default', true)->update(['default' => false]);

        // Set the selected storage as default
        $storage = StorageSetting::find($id);

        if ($storage) {
            $storage->default = true;
            $storage->save();
        }
    }

    public function destroy($id)
    {
        $storage = StorageSetting::find($id);

        if ($storage) {
            $isDefault = $storage->default;
            $storage->delete();

            if ($isDefault) {
                $newDefault = StorageSetting::first();
                if ($newDefault) {
                    $newDefault->default = true;
                    $newDefault->save();
                }
            }
        }
    }

}
