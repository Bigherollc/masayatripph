{{-- {{dd($blogs)}} --}}
<div>
    @if (session()->has('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <section class="header-section">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="#" class="write-blog-btn" wire:click.prevent="toggleWriteMode">Write Blog</a>
            <div class="search-bar-container w-50">
                <i class="fa fa-search"></i>
                <input type="text" class="search-bar" placeholder="Search for blogs..."
                    wire:model.live.debounce.500ms="searchTerm">
            </div>
        </div>
    </section>

    <section class="featured-section">
        <div class="container">
            <h3 class="text-center">Featured Blogs</h3>

            @if ($featuredBlogs->isNotEmpty())
                <div id="featuredBlogsCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach ($featuredBlogs as $featured)
                            <button type="button" data-bs-target="#featuredBlogsCarousel"
                                data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"
                                aria-current="true" aria-label="Slide {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                    <div class="carousel-inner">
                        @foreach ($featuredBlogs as $featured)
                            @php
                                $image = $featured->media->first()
                                    ? Storage::url($featured->media->first()->file_path)
                                    : asset('customer/images/post_default_image.png');
                            @endphp
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <img src="{{ $image }}" class="d-block w-100" alt="{{ $featured->title }}">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>{{ $featured->title }}</h5>
                                    <p>By {{ $featured->user->name ?? 'Unknown' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#featuredBlogsCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#featuredBlogsCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            @else
                <p class="text-center w-100">No featured blogs available yet.</p>
            @endif
        </div>
    </section>

    <section class="blog-listing-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="sidebar">
                        @foreach ($filterGroups as $key => $items)
                            @if ($items->isNotEmpty())
                                <div class="filter-card">
                                    <h5>Filter by {{ ucfirst($key) }}</h5>
                                    @foreach ($items as $item)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                wire:model.live="selected{{ ucfirst($key) }}"
                                                value="{{ $item->id ?? $item }}"
                                                id="filter-{{ Str::singular($key) }}-{{ $item->id ?? Str::slug($item) }}">
                                            <label class="form-check-label"
                                                for="filter-{{ Str::singular($key) }}-{{ $item->id ?? Str::slug($item) }}">
                                                {{ $item->name ?? $item }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-9">
                    <div wire:loading.delay wire:target="searchTerm" class="w-100 text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove wire:target="searchTerm">
                        <div class="blog-content">
                            <div class="blog-grid">
                                @if ($blogs && count($blogs) === 0)
                                    <p class="text-center w-100">No blogs found.</p>
                                @else
                                    @foreach ($blogs as $blog)
                                        <div class="blog-card">
                                            @php
                                                $image = $blog->media->first()
                                                    ? Storage::url($blog->media->first()->file_path)
                                                    : asset('customer/images/post_default_image.png');
                                            @endphp
                                            <a href="{{ route('blog-detail', ['id' => $blog->id]) }}"
                                                class="blog-card-link">
                                                <img src="{{ $image }}" alt="{{ $blog->title }}"
                                                    class="blog-card-image">
                                                <div class="blog-card-content">
                                                    <span class="category">{{ $blog->country }}</span>
                                                    <h4>{{ $blog->title }}</h4>
                                                    <p>{{ Str::limit($blog->content, 100) }}</p>
                                                </div>
                                            </a>
                                            <div class="blog-card-footer">
                                                <div class="engagement-icons">
                                                    <i class="fa fa-thumbs-up  @if (auth()->check()) @if ($this->hasReacted($blog->id, 'like'))
                                                            text-danger @endif
@else
text-danger
                                                        @endif cursor-pointer"
                                                        wire:click="toggleReaction({{ $blog->id }}, 'likes_count')"></i>
                                                    <span
                                                        class="like-count">{{ $this->getReactionCount($blog->id, 'likes_count') }}</span>

                                                    <i class="fa fa-thumbs-down @if (auth()->check()) @if ($this->hasReacted($blog->id, 'dislike'))
                                                            text-danger @endif
@else
text-danger
                                                        @endif cursor-pointer"
                                                        wire:click="toggleReaction({{ $blog->id }}, 'dislikes_count')"></i>
                                                    <span
                                                        class="dislike-count">{{ $this->getReactionCount($blog->id, 'dislikes_count') }}</span>

                                                    <i class="fa fa-share-alt cursor-pointer"
                                                        wire:click="toggleShareMode({{ $blog->id }})"></i>
                                                    <span
                                                        class="share-count">{{ $this->getReactionCount($blog->id, 'shares_count') }}</span>

                                                </div>
                                                <div class="author-info">
                                                    <span>By {{ $blog->user->name ?? 'User' }}</span>
                                                </div>
                                            </div>

                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <section class="pagination-section">
                            <div class="container">
                                <div class="pagination">
                                    {{ $blogs->links() }}
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($writeMode)
        <div class="modal show d-block" style="background: rgba(0,0,0,0.5)">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create a New Blog Post</h5>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="createBlog">
                            <div class="mb-3">
                                <label class="form-label">Blog Title</label>
                                <input type="text" class="form-control" wire:model="title">
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Country</label>
                                    {{-- <input type="text" class="form-control" wire:model="country"> --}}
                                    <select class="form-control" wire:model="country">
                                        <option value="">Select country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->name }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('country')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" wire:model="city">
                                    @error('city')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" wire:model="category_id">
                                    <option value="">-- Select Category --</option>
                                    @foreach ($filterGroups['categories'] as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" wire:model="image">
                                <div wire:loading wire:target="image" class="mt-2">Uploading...</div>
                                @if ($image)
                                    <img src="" width="120" class="mt-2">
                                @endif
                                @error('image')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Blog Content</label>

                                <div wire:ignore x-data="{ description: @entangle('description').defer }" x-init="tinymce.init({
                                    selector: '#post_description',
                                    height: 300,
                                    plugins: 'link lists image code table',
                                    toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | code',
                                    setup: function(editor) {
                                        editor.on('init', function() {
                                            editor.setContent(description || '');
                                        });
                                        editor.on('change blur keyup', function() {
                                            description = editor.getContent();
                                            $wire.set('description', description); // push value into Livewire
                                        });
                                    }
                                });">
                                    {{-- ❌ remove wire:model, ✅ use x-model to bind with Alpine --}}
                                    <textarea id="post_description" x-model="description" class="form-control"></textarea>
                                </div>

                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-primary">
                                <span wire:loading.remove>Publish Blog Post</span>
                                <span wire:loading>Publishing...</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($shareMode)
        <div id="shareModal" class="modal show d-block" style="background: rgba(0,0,0,0.5)">
            <div class="modal-content small-modal p-4 rounded shadow-lg">
                <span class="close-btn" wire:click="$set('shareMode', false)"
                    style="cursor:pointer; font-size:1.5rem;">&times;</span>

                <h3 class="mb-3"> Share this Blog</h3>

                <div class="share-options d-flex gap-3">
                    <!-- Facebook Share -->
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                        class="share-btn facebook-btn btn btn-primary d-flex align-items-center gap-2" target="_blank"
                        rel="noopener noreferrer">
                        <i class="fa fa-facebook"></i> Facebook
                    </a>

                    <!-- Instagram Share -->
                    <a href="https://www.instagram.com/?url={{ urlencode($shareUrl) }}"
                        class="share-btn instagram-btn btn btn-danger d-flex align-items-center gap-2" target="_blank"
                        rel="noopener noreferrer">
                        <i class="fa fa-instagram"></i> Instagram
                    </a>

                    <!-- Copy Link -->
                    <button type="button"
                        class="share-btn btn copy-btn btn-outline-secondary d-flex align-items-center gap-2"
                        onclick="navigator.clipboard.writeText('{{ $shareUrl }}'); alert('Link copied to clipboard!');">
                        <i class="fa fa-link"></i> Copy Link
                    </button>
                </div>
            </div>
        </div>
    @endif




</div>
