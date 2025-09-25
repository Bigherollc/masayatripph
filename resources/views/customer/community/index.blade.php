@extends('customer.components.layout')

@section('title', 'Community Blog')

@section('customPageCSS')
<style>

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }

    .header-section {
        background-color: #fff;
        padding: 30px 0;
        border-bottom: 1px solid #e9e9e9;
        margin-bottom: 40px;
    }

    .write-blog-btn {
        background-color: #f614cd;
        color: #fff;
        font-weight: 600;
        padding: 10px 25px;
        border-radius: 50px;
        transition: background-color 0.3s ease;
    }

    .write-blog-btn:hover {
        background-color: #d800b2;
    }

    .search-bar-container {
        position: relative;
    }

    .search-bar {
        width: 100%;
        padding: 12px 20px 12px 50px;
        border-radius: 50px;
        border: 1px solid #ddd;
        font-size: 16px;
        outline: none;
        transition: border-color 0.3s ease;
    }

    .search-bar:focus {
        border-color: #f614cd;
    }

    .search-bar-container i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
    }

    /* Main Content */
    .blog-listing-section {
        display: flex;
        gap: 30px;
    }

    .sidebar {
        width: 280px;
        flex-shrink: 0;
    }

    .blog-content {
        flex-grow: 1;
    }

    .filter-card {
        background-color: #fff;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .filter-card h5 {
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
    }

    .filter-card ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .filter-card li {
        margin-bottom: 10px;
    }

    .filter-card a {
        color: #555;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .filter-card a:hover {
        color: #f614cd;
    }

    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }

    /* Blog Card */
    .blog-card {
        background-color: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .blog-card:hover {
        transform: translateY(-5px);
    }

    .blog-card-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .blog-card-content {
        padding: 20px;
        flex-grow: 1;
    }

    .blog-card-content .category {
        font-size: 14px;
        color: #f614cd;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .blog-card-content h4 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .blog-card-content p {
        font-size: 15px;
        color: #666;
        margin-bottom: 15px;
    }

    .blog-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        border-top: 1px solid #e9e9e9;
    }

    .engagement-icons i {
        font-size: 18px;
        color: #666;
        cursor: pointer;
        margin-right: 15px;
    }

    .engagement-icons i:hover {
        color: #f614cd;
    }

    .engagement-icons .like-count,
    .engagement-icons .dislike-count {
        font-size: 14px;
        margin-left: 5px;
    }

    .author-info {
        display: flex;
        align-items: center;
    }

    .author-info img {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        margin-right: 10px;
    }

    .author-info span {
        font-size: 14px;
        color: #555;
    }

    /* Featured Blogs */
    .featured-section {
        background-color: #fff;
        border-radius: 10px;
        padding: 30px;
        margin-bottom: 40px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .featured-section h3 {
        font-weight: 700;
        margin-bottom: 25px;
        text-align: center;
    }

    .featured-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
    }

    .featured-card {
        background-color: #f9f9f9;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 15px;
    }

    .featured-card-image {
        width: 100px;
        height: 100px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .featured-card-content h5 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .featured-card-content span {
        font-size: 14px;
        color: #888;
    }

    /* Pagination */
    .pagination-section {
        display: flex;
        justify-content: center;
        margin-top: 40px;
    }

    .pagination a {
        color: #555;
        padding: 8px 16px;
        text-decoration: none;
        transition: background-color .3s;
        border: 1px solid #ddd;
        margin: 0 4px;
        border-radius: 5px;
    }

    .pagination a.active {
        background-color: #f614cd;
        color: white;
        border: 1px solid #f614cd;
    }

    .pagination a:hover:not(.active) {
        background-color: #ddd;
    }

    /* Responsive adjustments */
    @media (max-width: 991px) {
        .blog-listing-section {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            margin-bottom: 30px;
        }

        .featured-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .header-section .d-flex {
            flex-direction: column;
            gap: 20px;
        }

        .search-bar-container {
            width: 100%;
        }

        .write-blog-btn {
            width: 100%;
            text-align: center;
        }
    }

    /* Add these styles to your existing <style> block */

    /* Modal styles */
    .modal {
        display: none; /* Hidden by default */
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.6);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background-color: #fefefe;
        margin: auto;
        padding: 30px;
        border-radius: 10px;
        width: 90%;
        max-width: 700px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        position: relative;
    }

    .modal-content .close-btn {
        color: #aaa;
        position: absolute;
        top: 15px;
        right: 25px;
        font-size: 28px;
        font-weight: bold;
        transition: color 0.3s ease;
    }

    .modal-content .close-btn:hover,
    .modal-content .close-btn:focus {
        color: #f614cd;
        text-decoration: none;
        cursor: pointer;
    }

    .modal-content h3 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    .modal-form-group {
        margin-bottom: 20px;
    }

    .modal-form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #555;
    }

    .modal-form-group input,
    .modal-form-group textarea,
    .modal-form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
        transition: border-color 0.3s ease;
    }

    .modal-form-group input:focus,
    .modal-form-group textarea:focus,
    .modal-form-group select:focus {
        border-color: #f614cd;
        outline: none;
    }

    .modal-form-group textarea {
        resize: vertical;
        min-height: 150px;
    }

    .modal-form-btn {
        display: block;
        width: 100%;
        background-color: #f614cd;
        color: #fff;
        font-weight: 600;
        padding: 12px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .modal-form-btn:hover {
        background-color: #d800b2;
    }

    .small-modal {
    max-width: 400px;
}

.share-options {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 20px;
}

.share-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px;
    border-radius: 8px;
    text-decoration: none;
    color: #fff;
    font-weight: 600;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.share-btn i {
    font-size: 20px;
    margin-right: 10px;
}

.share-btn.facebook-btn {
    background-color: #3b5998;
}

.share-btn.facebook-btn:hover {
    background-color: #2d4373;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.share-btn.instagram-btn {
    background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
}

.share-btn.instagram-btn:hover {
    background: linear-gradient(45deg, #d8822e, #ce5d31, #c51d36, #b21f57, #a41772);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

/* Add these styles to your customPageCSS section */

.form-check {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

.form-check-input {
    width: 20px;
    height: 20px;
    margin-right: 12px;
    cursor: pointer;
    border: 1px solid #ccc;
    border-radius: 5px;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    transition: background-color 0.2s ease, border-color 0.2s ease;
}

.form-check-input:checked {
    background-color: #f614cd;
    border-color: #f614cd;
}

.form-check-input:checked::after {
    content: '\f00c'; /* Font Awesome checkmark icon */
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    color: white;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
}

.form-check-label {
    cursor: pointer;
    color: #555;
    font-weight: 400;
}

.blog-card-link {
    text-decoration: none;
    color: inherit;
    display: block;
}

/* Ensure the hover effect applies to the entire link */
.blog-card-link:hover .blog-card {
    transform: translateY(-5px);
}
</style>
@endsection

@section('content')


<section class="header-section">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="#" class="write-blog-btn" id="open-modal-btn">Write Blog</a>

        <div class="search-bar-container w-50">
            <i class="fa fa-search"></i>
            <input type="text" class="search-bar" placeholder="Search for blogs, destinations, and more...">
        </div>
    </div>

</section>

<section class="featured-section">
    <div class="container">
        <h3 class="text-center">Featured Blogs</h3>
        <div class="featured-grid">
            <div class="featured-card">
                <img src="https://media.gettyimages.com/id/905508166/photo/female-food-blogger-using-laptop-and-working-from-home.jpg?s=2048x2048&w=gi&k=20&c=Do51bK4mG_j92NOQVaRW3J5KtUaz1L-FOCK2rGv1VZE=" alt="Featured Blog 1" class="featured-card-image">
                <div class="featured-card-content">
                    <h5>Exploring the Hidden Gems of the Philippines</h5>
                    <span>By Jane Doe, Travel Blogger</span>
                </div>
            </div>
            <div class="featured-card">
                <img src="https://media.gettyimages.com/id/905508166/photo/female-food-blogger-using-laptop-and-working-from-home.jpg?s=2048x2048&w=gi&k=20&c=Do51bK4mG_j92NOQVaRW3J5KtUaz1L-FOCK2rGv1VZE=" alt="Featured Blog 2" class="featured-card-image">
                <div class="featured-card-content">
                    <h5>A Gastronomic Journey Through Bali's Best Food Spots</h5>
                    <span>By John Smith, Food Critic</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="blog-listing-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="sidebar">
    <div class="filter-card">
        <h5>Filter by Country</h5>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="Philippines" id="filter-country-philippines">
            <label class="form-check-label" for="filter-country-philippines">
                Philippines
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="Indonesia" id="filter-country-indonesia">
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
            <input class="form-check-input" type="checkbox" value="Thailand" id="filter-country-thailand">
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

    ---

    <div class="filter-card">
        <h5>Filter by Categories</h5>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="Adventure" id="filter-category-adventure">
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
            <input class="form-check-input" type="checkbox" value="Luxury" id="filter-category-luxury">
            <label class="form-check-label" for="filter-category-luxury">
                Luxury
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="Culture" id="filter-category-culture">
            <label class="form-check-label" for="filter-category-culture">
                Culture
            </label>
        </div>
    </div>

    ---

    <div class="filter-card">
        <h5>Filter by Author</h5>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="Jane Doe" id="filter-author-jane">
            <label class="form-check-label" for="filter-author-jane">
                Jane Doe
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="John Smith" id="filter-author-john">
            <label class="form-check-label" for="filter-author-john">
                John Smith
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="Alex Chen" id="filter-author-alex">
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

                            <div class="blog-card" >
                                <img src="https://media.gettyimages.com/id/905508166/photo/female-food-blogger-using-laptop-and-working-from-home.jpg?s=2048x2048&w=gi&k=20&c=Do51bK4mG_j92NOQVaRW3J5KtUaz1L-FOCK2rGv1VZE=" alt="Blog Post 1" class="blog-card-image">
                                <div class="blog-card-content">
                                    <span class="category">Philippines</span>
                                    <h4>Top 5 Beaches in Palawan You Must Visit</h4>
                                    <p>Discover the crystal clear waters and breathtaking landscapes of Palawan's most famous beaches.</p>
                                </div>
                                <div class="blog-card-footer">
                                    <div class="engagement-icons">
                                        <i class="fa fa-thumbs-up"></i> <span class="like-count">125</span>
                                        <i class="fa fa-thumbs-down"></i> <span class="dislike-count">5</span>
                                        <i class="fa fa-share-alt" onclick="openShareModal('Top 5 Beaches in Palawan You Must Visit', 'Discover the crystal clear waters...', 'https://images.unsplash.com/photo-1616453664539-786d1a580a56?q=80&w=2940&auto=format&fit=crop')"></i>
                                    </div>
                                    <div class="author-info">
                                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=2864&auto=format&fit=crop" alt="Author" class="author-image">
                                        <span>By Alex Chen</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="/article/1" class="blog-card-link">
                            <div class="blog-card">
                                <img src="https://media.gettyimages.com/id/905508166/photo/female-food-blogger-using-laptop-and-working-from-home.jpg?s=2048x2048&w=gi&k=20&c=Do51bK4mG_j92NOQVaRW3J5KtUaz1L-FOCK2rGv1VZE=" alt="Blog Post 2" class="blog-card-image">
                                <div class="blog-card-content">
                                    <span class="category">Indonesia</span>
                                    <h4>A Serene Escape: A Day in Ubud's Rice Terraces</h4>
                                    <p>Immerse yourself in the tranquility and beauty of Bali's iconic Tegalalang Rice Terraces.</p>
                                </div>
                                <div class="blog-card-footer">
                                    <div class="engagement-icons">
                                        <i class="fa fa-thumbs-up"></i> <span class="like-count">88</span>
                                        <i class="fa fa-thumbs-down"></i> <span class="dislike-count">2</span>
                                        <i class="fa fa-share-alt"></i>
                                    </div>
                                    <div class="author-info">
                                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=2788&auto=format&fit=crop" alt="Author" class="author-image">
                                        <span>By Emily White</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="/article/1" class="blog-card-link">
                            <div class="blog-card">
                                <img src="https://media.gettyimages.com/id/905508166/photo/female-food-blogger-using-laptop-and-working-from-home.jpg?s=2048x2048&w=gi&k=20&c=Do51bK4mG_j92NOQVaRW3J5KtUaz1L-FOCK2rGv1VZE=" alt="Blog Post 3" class="blog-card-image">
                                <div class="blog-card-content">
                                    <span class="category">China</span>
                                    <h4>Shanghai's Modern Marvels: A City Guide</h4>
                                    <p>From towering skyscrapers to bustling markets, explore the vibrant energy of Shanghai.</p>
                                </div>
                                <div class="blog-card-footer">
                                    <div class="engagement-icons">
                                        <i class="fa fa-thumbs-up"></i> <span class="like-count">210</span>
                                        <i class="fa fa-thumbs-down"></i> <span class="dislike-count">10</span>
                                        <i class="fa fa-share-alt"></i>
                                    </div>
                                    <div class="author-info">
                                        <img src="https://images.unsplash.com/photo-1628155982845-0d2d3a35e4d1?q=80&w=2835&auto=format&fit=crop" alt="Author" class="author-image">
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


<div id="writeBlogModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h3>Create a New Blog Post</h3>
        {{-- <form action="{{ route('submit.blog') }}" method="POST" enctype="multipart/form-data"> --}}
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-form-group">
                <label for="blogTitle">Blog Title</label>
                <input type="text" id="blogTitle" name="title" required>
            </div>
            <div class="modal-form-group">
                <label for="blogCountry">Country</label>
                <select id="blogCountry" name="country" required>
                    <option value="">Select a Country</option>
                    <option value="Philippines">Philippines</option>
                    <option value="Indonesia">Indonesia</option>
                    <option value="China">China</option>
                    <option value="Thailand">Thailand</option>
                </select>
            </div>
            <div class="modal-form-group">
                <label for="blogState">State/Province</label>
                <input type="text" id="blogState" name="state" required>
            </div>
            <div class="modal-form-group">
                <label for="blogImage">Featured Image</label>
                <input type="file" id="blogImage" name="image" accept="image/*" required>
            </div>
            <div class="modal-form-group">
                <label for="blogContent">Blog Content</label>
                <textarea id="blogContent" name="content" required></textarea>
            </div>
            <button type="submit" class="modal-form-btn">Publish Blog Post</button>
        </form>
    </div>
</div>

<div id="shareModal" class="modal">
    <div class="modal-content small-modal">
        <span class="close-btn" onclick="closeShareModal()">&times;</span>
        <h3>Share this Blog</h3>
        <div class="share-options">
            <a href="#" id="share-facebook" target="_blank" class="share-btn facebook-btn">
                <i class="fa fa-facebook"></i> Share on Facebook
            </a>
            <a href="#" id="share-instagram" target="_blank" class="share-btn instagram-btn">
                <i class="fa fa-instagram"></i> Share on Instagram
            </a>
        </div>
    </div>
</div>

@endsection

@section('customPageJS')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById("writeBlogModal");
        const openModalBtn = document.getElementById("open-modal-btn");
        const closeBtn = document.querySelector(".close-btn");

        // When the user clicks the button, open the modal
        openModalBtn.onclick = function(event) {
            event.preventDefault(); // Prevent the default link behavior
            modal.style.display = "flex";
        }

        // When the user clicks on <span> (x), close the modal
        closeBtn.onclick = function() {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    });
    // Add these functions to your existing script
    function openShareModal(title, description, imageUrl) {
        const modal = document.getElementById("shareModal");
        const blogUrl = window.location.href; // This gets the current page's URL

        // Construct social media share links
        const facebookLink = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(blogUrl)}`;

        // Note: Instagram's sharing API is very limited. This will just open a new tab.
        // It's not possible to pre-fill content via a simple URL.
        const instagramLink = `https://www.instagram.com/`;

        // Set the links in the modal
        document.getElementById('share-facebook').href = facebookLink;
        document.getElementById('share-instagram').href = instagramLink;

        modal.style.display = 'flex';
    }

    function closeShareModal() {
        const modal = document.getElementById("shareModal");
        modal.style.display = 'none';
    }
</script>
@endsection

