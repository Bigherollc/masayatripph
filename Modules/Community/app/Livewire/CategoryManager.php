<?php

namespace Modules\Community\Livewire;

use App\Models\Post;
use App\Models\PostCategory;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $columns = [
        ['field' => 'name', 'title' => 'Title', ],
        ['field' => 'slug', 'title' => 'Slug'],

    ];

    public function toggleStatus($postId)
    {
        $post = Post::find($postId);
        if ($post) {
            $post->status = $post->status == 1 ? 0 : 1;
            $post->save();
        }
    }

     public function destroy($id)
    {
        PostCategory::where('id', $id)->delete();

        // Flash a success message if you want
        session()->flash('success', 'Package deleted successfully.');

        // Or just refresh pagination to avoid "empty page" issue
        $this->resetPage();
    }

    public function render()
    {
        $data = PostCategory::orderBy('id', 'desc')
        ->paginate(10);
        return view('community::livewire.category-manager',compact('data'));
    }
}
