@extends('layout')

@section('title', 'Restaurant Manager Dashboard')

@section('customPageCSS')
    @vite(['resources/assets/sass/app.scss'], 'build-restaurantmanagers')
    <style>
        .filter-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .filter-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .filter-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }
        
        .btn-clear {
            background: #6c5ce7;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .btn-clear:hover {
            background: #5a4fcf;
            color: white;
        }
        
        .status-section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
        }
        
        .status-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .status-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }
        
        .btn-add-restaurant {
            background: #6c5ce7;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .btn-add-restaurant:hover {
            background: #5a4fcf;
            color: white;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .btn-delete:hover {
            background: #c0392b;
            color: white;
        }
        
        .table-responsive {
            margin-top: 20px;
        }
        
        .table th {
            background: #f8f9fa;
            font-weight: 600;
            font-size: 14px;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }
        
        .table td {
            font-size: 14px;
            color: #555;
            vertical-align: middle;
        }
        
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        
        .role-badge {
            background: #e3f2fd;
            color: #1976d2;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-active {
            background: #e8f5e8;
            color: #2e7d32;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-inactive {
            background: #ffebee;
            color: #c62828;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
    </style>
@endsection

@section('content')
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Restaurant Management</a></li>
                                    <li class="breadcrumb-item active">Dashboard</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Restaurant Manager Dashboard</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <!-- Filter Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="filter-card">
                            <div class="filter-title">Filter Restaurant</div>
                            <div class="filter-subtitle">Select filter button to view results.</div>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="search" class="form-label">Search</label>
                                    <input type="text" class="form-control" id="search" placeholder="Search...">
                                </div>
                                <div class="col-md-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status">
                                        <option value="">All</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="role" class="form-label">Role</label>
                                    <select class="form-select" id="role">
                                        <option value="">All Roles</option>
                                        <option value="owner">Owner</option>
                                        <option value="manager">Manager</option>
                                        <option value="staff">Staff</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="location" class="form-label">Location</label>
                                    <select class="form-select" id="location">
                                        <option value="">All Locations</option>
                                        <option value="manila">Manila</option>
                                        <option value="cebu">Cebu</option>
                                        <option value="davao">Davao</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <button class="btn btn-clear" type="button">Clear Filter</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Restaurant Status Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="status-section">
                            <div class="status-title">My Restaurant Status</div>
                            <div class="status-subtitle">Below are the details of your restaurant assignment.</div>
                            
                            <div class="d-flex justify-content-end align-items-center mb-3">
                                <div>
                                    <button class="btn btn-add-restaurant" type="button">
                                        <i class="fas fa-plus"></i> Add Restaurant
                                    </button>
                                    <button class="btn btn-delete" type="button">
                                        <i class="fas fa-trash"></i> Delete Selected
                                    </button>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" class="form-check-input"></th>
                                            <th>ID</th>
                                            <th>Restaurant Name</th>
                                            <th>Location</th>
                                            <th>Contact Number</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($data['hasRestaurant'] && $data['restaurant'])
                                            <tr>
                                                <td><input type="checkbox" class="form-check-input"></td>
                                                <td>{{ $data['restaurant']->id }}</td>
                                                <td>{{ $data['restaurant']->name }}</td>
                                                <td>{{ $data['restaurant']->location ?? 'N/A' }}</td>
                                                <td>{{ $data['restaurant']->contact_number ?? 'N/A' }}</td>
                                                <td><span class="role-badge">{{ ucfirst($data['role']) }}</span></td>
                                                <td>
                                                    @if($data['restaurant']->status == 'active')
                                                        <span class="status-active">Active</span>
                                                    @else
                                                        <span class="status-inactive">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                            Actions
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item" href="#"><i class="fas fa-edit"></i> Edit</a></li>
                                                            <li><a class="dropdown-item" href="#"><i class="fas fa-eye"></i> View</a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash"></i> Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="8" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="fas fa-utensils fa-3x mb-3"></i>
                                                        <h5>No Restaurant Assigned</h5>
                                                        <p>You haven't been assigned to any restaurant yet. Contact your administrator or create a new restaurant profile.</p>
                                                        <button class="btn btn-add-restaurant" type="button">
                                                            <i class="fas fa-plus"></i> Create Restaurant Profile
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination -->
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" aria-label="Previous">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Next">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-restaurantmanagers')
    <script>
        // Clear filter functionality
        document.querySelector('.btn-clear').addEventListener('click', function() {
            document.getElementById('search').value = '';
            document.getElementById('status').value = '';
            document.getElementById('role').value = '';
            document.getElementById('location').value = '';
        });

        // Global logout function
        window.logout = function() {
            if (confirm('Are you sure you want to logout?')) {
                // Create and submit logout form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("partner.logout") }}';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        };
    </script>
@endsection
