@extends('customer.components.layout')

@section('title', 'Community Blog')

@section('customPageCSS')
<link rel="stylesheet" href="{{ asset('customer/css/community.css') }}">
@endsection

@section('content')
    <livewire:community::community-blog/>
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
