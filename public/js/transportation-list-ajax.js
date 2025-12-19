// Transportation List AJAX Functionality
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('searchLocation');
    const listContainer = document.querySelector('.col-sm-12.col-lg-9.p-2 .row');
    const paginationContainer = document.querySelector('.col-sm-12.col-lg-9.p-2 .row.mt-3');
    let searchTimeout;

    // Function to perform AJAX request
    function performAjaxSearch() {
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);

        // Show loading state
        listContainer.innerHTML = '<div class="col-12 text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';

        fetch(form.action + '?' + params.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
            .then(response => response.text())
            .then(html => {
                // Update the list
                listContainer.innerHTML = html;

                // Update pagination
                updatePagination(params);

                // Update URL without reload
                const newUrl = form.action + '?' + params.toString();
                window.history.pushState({ path: newUrl }, '', newUrl);
            })
            .catch(error => {
                console.error('Error:', error);
                listContainer.innerHTML = '<div class="col-12 text-center py-5"><h4 class="text-danger">Error loading results. Please try again.</h4></div>';
            });
    }

    // Function to update pagination
    function updatePagination(params) {
        fetch(form.action + '?' + params.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
            .then(response => response.text())
            .then(html => {
                // Extract pagination from response
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;
                const paginationHtml = tempDiv.querySelector('.pagination');
                if (paginationHtml && paginationContainer) {
                    paginationContainer.innerHTML = '<div class="col-md-12 d-flex justify-content-center">' + paginationHtml.outerHTML + '</div>';
                    attachPaginationListeners();
                } else if (paginationContainer) {
                    paginationContainer.innerHTML = '';
                }
            });
    }

    // Attach pagination click listeners
    function attachPaginationListeners() {
        const paginationLinks = paginationContainer.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const url = new URL(this.href);
                const page = url.searchParams.get('page');
                if (page) {
                    const pageInput = document.createElement('input');
                    pageInput.type = 'hidden';
                    pageInput.name = 'page';
                    pageInput.value = page;

                    // Remove existing page input if any
                    const existingPageInput = form.querySelector('input[name="page"]');
                    if (existingPageInput) {
                        existingPageInput.remove();
                    }

                    form.appendChild(pageInput);
                    performAjaxSearch();
                }
            });
        });
    }

    // Search input with debounce
    const locationInput = document.getElementById('location');
    if (locationInput) {
        locationInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performAjaxSearch();
            }, 500); // 500ms debounce
        });
    }

    // Date input
    const dateInput = document.getElementById('date');
    if (dateInput) {
        dateInput.addEventListener('change', function () {
            performAjaxSearch();
        });
    }

    // Sort dropdown
    const sortSelect = document.getElementById('sort');
    if (sortSelect) {
        sortSelect.addEventListener('change', function () {
            performAjaxSearch();
        });
    }

    // Filter checkboxes
    const filterCheckboxes = document.querySelectorAll('.filter-checkbox');
    filterCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            performAjaxSearch();
        });
    });

    // Form submit (search button)
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            performAjaxSearch();
        });
    }

    // Initialize pagination listeners
    attachPaginationListeners();

    // Filter toggle functionality
    document.querySelectorAll('[data-toggle="filter"]').forEach(button => {
        button.addEventListener('click', function () {
            const filterContainer = this.nextElementSibling;
            const filterIcon = this.querySelector('.filter-icon');

            if (filterContainer.style.display === 'none' || filterContainer.style.display === '') {
                filterContainer.style.display = 'block';
                filterIcon.style.transform = 'rotate(180deg)';
            } else {
                filterContainer.style.display = 'none';
                filterIcon.style.transform = 'rotate(0deg)';
            }
        });
    });
});
