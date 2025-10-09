<?php

namespace Modules\Community\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class PostManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $columns = [
        ['field' => 'title', 'title' => 'Title', ],
        // ['field' => 'description', 'title' => 'Description'],
        ['field' => 'city', 'title' => 'City'],
        ['field' => 'country', 'title' => 'Country'],
        ['field' => 'status', 'title' => 'Status', 'type' => 'post_status'],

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
        Post::where('id', $id)->delete();

        // Flash a success message if you want
        session()->flash('success', 'Package deleted successfully.');

        // Or just refresh pagination to avoid "empty page" issue
        $this->resetPage();
    }

    public function render()
    {
        $data = Post::with('user', 'category', 'media')
        ->orderBy('created_at', 'desc')
        ->paginate(10);
        return view('community::livewire.post-manager',compact('data'));
    }
}
