<div>
    {{-- Session Message for successful post creation --}}
    @if (session()->has('message'))
        <div class="alert alert-success container">
            {{ session('message') }}
        </div>
    @endif

    <section class="header-section">
        <div class="container d-flex justify-content-between align-items-center">
            {{-- Button to open the modal via a Livewire action --}}
            <a href="#" class="write-blog-btn" wire:click.prevent="toggleWriteMode">Write Blog</a>

            <div class="search-bar-container w-50">
                <i class="fa fa-search"></i>
                {{-- Use wire:model.live.debounce to search as the user types --}}
                <input wire:model.live.debounce.500ms="searchTerm" class="search-bar" type="text"
                    placeholder="Search for blogs, destinations, and more..." />
            </div>
        </div>
    </section>
    {{-- <section class="featured-section">
        <div class="container">
            <h3 class="text-center">Featured Blogs</h3>
            <div class="featured-grid">
                @if ($featuredBlogs && $featuredBlogs->count())
                    @foreach ($featuredBlogs as $featuredBlog)
                        <div class="featured-card">
                            <img src="https://media.gettyimages.com/id/905508166/photo/female-food-blogger-using-laptop-and-working-from-home.jpg?s=2048x2048&w=gi&k=20&c=Do51bK4mG_j92NOQVaRW3J5KtUaz1L-FOCK2rGv1VZE="
                                alt="Featured Blog 1" class="featured-card-image">

                            <div class="featured-card-content">
                                <h5>{{ $featuredBlog->title }}</h5>
                                <span>By {{ $featuredBlog->user->name ?? 'John Doe' }}</span>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section> --}}

    <section class="featured-section">
        <div class="container">
            <h3 class="text-center">Featured Blogs</h3>
            <div class="featured-grid">
                <div class="featured-card">
                    <img src="https://media.gettyimages.com/id/905508166/photo/female-food-blogger-using-laptop-and-working-from-home.jpg?s=2048x2048&w=gi&k=20&c=Do51bK4mG_j92NOQVaRW3J5KtUaz1L-FOCK2rGv1VZE="
                        alt="Featured Blog 1" class="featured-card-image">
                    <div class="featured-card-content">
                        <h5>Exploring the Hidden Gems of the Philippines</h5>
                        <span>By Jane Doe, Travel Blogger</span>
                    </div>
                </div>
                <div class="featured-card">
                    <img src="https://media.gettyimages.com/id/905508166/photo/female-food-blogger-using-laptop-and-working-from-home.jpg?s=2048x2048&w=gi&k=20&c=Do51bK4mG_j92NOQVaRW3J5KtUaz1L-FOCK2rGv1VZE="
                        alt="Featured Blog 2" class="featured-card-image">
                    <div class="featured-card-content">
                        <h5>A Gastronomic Journey Through Bali's Best Food Spots</h5>
                        <span>By John Smith, Food Critic</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <section class="blog-listing-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="sidebar">
                        <div class="filter-card">
                            <h5>Filter by Country</h5>
                            @foreach ($filterGroups['countries'] as $country)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" wire:model="selectedCountries"
                                        value="{{ $country }}" id="filter-country-philippines">
                                    <label class="form-check-label" for="filter-country-philippines">
                                        {{ $country }}
                                    </label>
                                </div>
                            @endforeach

                        </div>

                        <div class="filter-card">
                            <h5>Filter by Categories</h5>
                            @foreach ($filterGroups['categories'] as $category)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="{{ $category->id }}"
                                        wire:model.live="selectedCategories" id="cat-{{ $category->id }}">
                                    <label class="form-check-label" for="filter-category-adventure">
                                        {{ $category->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <div class="filter-card">
                            <h5>Filter by Author</h5>
                            @foreach ($filterGroups['authors'] as $author)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="{{ $author->id }}"
                                        id="author-{{ $author->id }}">
                                    <label class="form-check-label" for="filter-author-jane">
                                        {{ $author->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="blog-content">
                        <div class="blog-grid">

                            @foreach ($blogs as $blog)
                                <div class="blog-card">
                                    <a href="/article/ph-1" class="blog-card-link">
                                        <img src="https://media.gettyimages.com/id/905508166/photo/female-food-blogger-using-laptop-and-working-from-home.jpg?s=2048x2048&w=gi&k=20&c=Do51bK4mG_j92NOQVaRW3J5KtUaz1L-FOCK2rGv1VZE="
                                            alt="Blog Post 1" class="blog-card-image">
                                        <div class="blog-card-content">
                                            <span class="category">Philippines</span>
                                            <h4>Top 5 Beaches in Palawan You Must Visit</h4>
                                            <p>Discover the crystal clear waters and breathtaking landscapes of
                                                Palawan's
                                                most
                                                famous beaches.</p>
                                        </div>
                                    </a>
                                    <div class="blog-card-footer">
                                        <div class="engagement-icons">
                                            <i class="fa fa-thumbs-up"></i> <span class="like-count">125</span>
                                            <i class="fa fa-thumbs-down"></i> <span class="dislike-count">5</span>
                                            <i class="fa fa-share-alt"
                                                onclick="openShareModal('Top 5 Beaches in Palawan You Must Visit', 'Discover the crystal clear waters...', 'https://images.unsplash.com/photo-1616453664539-786d1a580a56?q=80&w=2940&auto=format&fit=crop')"></i>
                                        </div>
                                        <div class="author-info">
                                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=2864&auto=format&fit=crop"
                                                alt="Author" class="author-image">
                                            <span>By Alex Chen</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}


    <section class="blog-listing-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="sidebar">
                        <div class="filter-card">
                            <h5>Filter by Country</h5>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Philippines"
                                    id="filter-country-philippines">
                                <label class="form-check-label" for="filter-country-philippines">
                                    Philippines
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Indonesia"
                                    id="filter-country-indonesia">
                                <label class="form-check-label" for="filter-country-indonesia">
                                    Indonesia
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="China" id="filter-country-china">
                                <label class="form-check-label" for="filter-country-china">
                                    China
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Thailand"
                                    id="filter-country-thailand">
                                <label class="form-check-label" for="filter-country-thailand">
                                    Thailand
                                </label>
                            </div>
                        </div>

                        <div class="filter-card">
                            <h5>Filter by State/Province</h5>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Luzon" id="filter-state-luzon">
                                <label class="form-check-label" for="filter-state-luzon">
                                    Luzon
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Visayas" id="filter-state-visayas">
                                <label class="form-check-label" for="filter-state-visayas">
                                    Visayas
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Mindanao" id="filter-state-mindanao">
                                <label class="form-check-label" for="filter-state-mindanao">
                                    Mindanao
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Bali" id="filter-state-bali">
                                <label class="form-check-label" for="filter-state-bali">
                                    Bali
                                </label>
                            </div>
                        </div>
                        <div class="filter-card">
                            <h5>Filter by Categories</h5>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Adventure"
                                    id="filter-category-adventure">
                                <label class="form-check-label" for="filter-category-adventure">
                                    Adventure
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Food" id="filter-category-food">
                                <label class="form-check-label" for="filter-category-food">
                                    Food
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Luxury"
                                    id="filter-category-luxury">
                                <label class="form-check-label" for="filter-category-luxury">
                                    Luxury
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Culture"
                                    id="filter-category-culture">
                                <label class="form-check-label" for="filter-category-culture">
                                    Culture
                                </label>
                            </div>
                        </div>
                        <div class="filter-card">
                            <h5>Filter by Author</h5>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Jane Doe"
                                    id="filter-author-jane">
                                <label class="form-check-label" for="filter-author-jane">
                                    Jane Doe
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="John Smith"
                                    id="filter-author-john">
                                <label class="form-check-label" for="filter-author-john">
                                    John Smith
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Alex Chen"
                                    id="filter-author-alex">
                                <label class="form-check-label" for="filter-author-alex">
                                    Alex Chen
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="blog-content">
                        <div class="blog-grid">
                            <a href="/article/ph-1" class="blog-card-link">

                                <div class="blog-card">
                                    <img src="data:image/jpeg;base64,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"
                                        alt="Blog Post 1" class="blog-card-image">
                                    <div class="blog-card-content">
                                        <span class="category">Philippines</span>
                                        <h4>Top 5 Beaches in Palawan You Must Visit</h4>
                                        <p>Discover the crystal clear waters and breathtaking landscapes of Palawan's most
                                            famous beaches.</p>
                                    </div>
                                    <div class="blog-card-footer">
                                        <div class="engagement-icons">
                                            <i class="fa fa-thumbs-up"></i> <span class="like-count">125</span>
                                            <i class="fa fa-thumbs-down"></i> <span class="dislike-count">5</span>
                                            <i class="fa fa-share-alt"
                                                onclick="openShareModal('Top 5 Beaches in Palawan You Must Visit', 'Discover the crystal clear waters...', 'https://images.unsplash.com/photo-1616453664539-786d1a580a56?q=80&w=2940&auto=format&fit=crop')"></i>
                                        </div>
                                        <div class="author-info">
                                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=2864&auto=format&fit=crop"
                                                alt="Author" class="author-image">
                                            <span>By Alex Chen</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="/article/1" class="blog-card-link">
                                <div class="blog-card">
                                    <img src="data:image/jpeg;base64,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"
                                        alt="Blog Post 2" class="blog-card-image">
                                    <div class="blog-card-content">
                                        <span class="category">Indonesia</span>
                                        <h4>Exploring Kyoto: A Journey Through Japan’s Cultural Heart</h4>
                                        <p>Step into the enchanting world of Kyoto,where ancient temples meet serene gardens.</p>
                                    </div>
                                    <div class="blog-card-footer">
                                        <div class="engagement-icons">
                                            <i class="fa fa-thumbs-up"></i> <span class="like-count">88</span>
                                            <i class="fa fa-thumbs-down"></i> <span class="dislike-count">2</span>
                                            <i class="fa fa-share-alt"></i>
                                        </div>
                                        <div class="author-info">
                                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=2788&auto=format&fit=crop"
                                                alt="Author" class="author-image">
                                            <span>By Emily White</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="/article/1" class="blog-card-link">
                                <div class="blog-card">
                                    <img src="data:image/jpeg;base64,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"
                                        alt="Blog Post 3" class="blog-card-image">
                                    <div class="blog-card-content">
                                        <span class="category">China</span>
                                        <h4>The Ultimate Guide to Italian Cuisine</h4>
                                        <p>From pasta to pizza, Italian cuisine offers endless flavors. Learn the secrets of authentic recipes, specialties, and the history behind Italy’s culinary treasures.</p>
                                    </div>
                                    <div class="blog-card-footer">
                                        <div class="engagement-icons">
                                            <i class="fa fa-thumbs-up"></i> <span class="like-count">210</span>
                                            <i class="fa fa-thumbs-down"></i> <span class="dislike-count">10</span>
                                            <i class="fa fa-share-alt"></i>
                                        </div>
                                        <div class="author-info">
                                            <img src="https://plus.unsplash.com/premium_photo-1671656349322-41de944d259b?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8ZmFjZXxlbnwwfHwwfHx8MA%3D%3D"
                                                alt="Author" class="author-image">
                                            <span>By David Lee</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="pagination-section">
        <div class="container">
            <div class="pagination">
                <a href="#">&laquo;</a>
                <a href="#" class="active">1</a>
                <a href="#">2</a>
                <a href="#">3</a>
                <a href="#">&raquo;</a>
            </div>
        </div>
    </section>

    <div id="writeBlogModal" class="modal" style="display: {{ $writeMode ? 'block' : 'none' }};">
        <div class="modal-content">
            {{-- Close button uses the closeModal Livewire action --}}
            <span class="close-btn" wire:click="closeModal">&times;</span>
            <h3>Create a New Blog Post</h3>

            {{-- The form submission is handled by Livewire --}}
            <form wire:submit.prevent="saveBlog">
                <div class="modal-form-group">
                    <label for="blogTitle">Blog Title</label>
                    <input type="text" id="blogTitle" wire:model="title">
                    @error('title')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="blogCategory">Category</label>
                    <select id="blogCategory" wire:model="category_id">
                        <option value="">Select a Category</option>
                        @foreach ($filterGroups['categories'] as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="blogCountry">Country</label>
                    <input type="text" id="blogCountry" wire:model="country">
                    @error('country')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="blogState">State/Province</label>
                    <input type="text" id="blogState" wire:model="state">
                    @error('state')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="blogImage">Featured Image</label>
                    <input type="file" id="blogImage" wire:model="image">
                    {{-- Loading indicator for file upload --}}
                    <div wire:loading wire:target="image">Uploading...</div>
                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="blogContent">Blog Content</label>
                    {{-- Note: For a rich text editor, you'd need AlpineJS integration --}}
                    <textarea id="blogContent" wire:model="content" rows="10"></textarea>
                    @error('content')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <button type="button" wire:click="closeModal" class="modal-form-btn">Publish Blog Post</button>
            </form>
        </div>
    </div>

    @if ($shareMode && $currentBlogForSharing)
        <div id="shareModal" class="modal" style="display: block;">
            <div class="modal-content small-modal">
                <span class="close-btn" wire:click="closeModal">&times;</span>
                <h3>Share this Blog</h3>
                <p><strong>{{ $currentBlogForSharing->title }}</strong></p>
                <div class="share-options">
                    {{-- Dynamically generate share links --}}
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $currentBlogForSharing->slug)) }}"
                        target="_blank" class="share-btn facebook-btn">
                        <i class="fa fa-facebook"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.show', $currentBlogForSharing->slug)) }}&text={{ urlencode($currentBlogForSharing->title) }}"
                        target="_blank" class="share-btn twitter-btn">
                        <i class="fa fa-twitter"></i> Share on Twitter
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
