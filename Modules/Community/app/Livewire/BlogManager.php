<?php

namespace Modules\Community\Livewire;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class BlogManager extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    public $perPage = 9;
    public $page=1;

    // Data properties available to Blade
    public $blogs;
    public $featuredBlogs;
    public $filterGroups;

    // Search & Filter
    public $searchTerm = '';
    public $selectedCategories = [];
    public $selectedCountries = [];
    public $selectedAuthors = [];

    // Modal & State
    public $writeMode = false;
    public $shareMode = false;
    public $currentBlogId;

    // Form
    public $title, $country, $state, $category_id, $content, $image;

    protected $rules = [
        'title' => 'required|min:10|max:255',
        'country' => 'required|string',
        'state' => 'required|string',
        'category_id' => 'required|exists:post_categories,id',
        'content' => 'required|min:50',
        'image' => 'required|image|max:2048',
    ];

    public function toggleWriteMode(){
        $this->writeMode = !$this->writeMode;
    }

    public function closeModal(){
        $this->writeMode = false;
    }

    public function mount()
    {
        $this->loadFeaturedBlogs();
    }


    public function loadFeaturedBlogs()
    {
        $this->featuredBlogs = Post::where('is_featured', true)
            ->latest()
            ->limit(2)
            ->get();
    }

    public function updating($property)
    {
        if (in_array($property, ['searchTerm', 'selectedCategories', 'selectedCountries', 'selectedAuthors'])) {
            $this->resetPage();
        }
    }

    public function loadBlogs()
    {
        $query = Post::with(['user', 'category', 'media'])
            // ->withCount([
            //     'reactions as likes_count' => fn($q) => $q->where('reaction', 'like'),
            //     'reactions as dislikes_count' => fn($q) => $q->where('reaction', 'dislike'),
            // ])
            ->latest();

        if (auth()->check()) {
            $query->with(['reactions' => fn($q) => $q->where('user_id', auth()->id())]);
        }

        if ($this->searchTerm) {
            $query->where(fn($q) =>
                $q->where('title', 'like', "%{$this->searchTerm}%")
                  ->orWhere('content', 'like', "%{$this->searchTerm}%")
            );
        }

        if ($this->selectedCategories) $query->whereIn('category_id', $this->selectedCategories);
        if ($this->selectedCountries) $query->whereIn('country', $this->selectedCountries);
        if ($this->selectedAuthors) $query->whereIn('user_id', $this->selectedAuthors);

        $this->blogs = $query->skip($this->page*$this->perPage)->take($this->perPage)->get();

        $this->filterGroups = [
            'categories' => PostCategory::orderBy('name')->get(),
            'countries' => Post::select('country')->distinct()->orderBy('country')->get()->pluck('country'),
            'authors' => User::whereHas('posts')->get(),
        ];
    }


    public function render()
    {
        $this->loadBlogs();
        return view('community::livewire.client.community-manager');
    }
}

