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
        ['field' => 'region', 'title' => 'Region'],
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

    public function destroy($id){
        $storage = StorageSetting::find($id);
        $storage->delete();
    }
}
