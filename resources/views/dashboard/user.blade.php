@extends('dashboard.layouts.main')
@section('content')

<div class="container user-page">
    <div class="d-flex justify-content-between align-items-center my-3 p-1">
        <h4 class="ms-1">Users</h4>
        <button class="btn add-btn px-3" data-bs-toggle="tooltip" title="Add New User">
            <i class="bi bi-plus-lg"></i> Add New
        </button>
    </div>

    <div class="table-user table-hover">
        <table class="table align-middle">
            <thead class="text-center border-bottom border-secondary">
                <tr>
                    <th>User ID</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>U-001</td>
                    <td>muichiro@example.com</td>
                    <td>tokito.muichiro</td>
                    <td>Admin</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn-table btn-sm btn-primary dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Active
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Active</a></li>
                                <li><a class="dropdown-item" href="#">Pending</a></li>
                                <li><a class="dropdown-item" href="#">Inactive</a></li>
                            </ul>
                        </div>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary me-1" title="Edit User">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" title="Delete User">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>U-002</td>
                    <td>fahima@example.com</td>
                    <td>fahima.akter</td>
                    <td>Staff</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn-table btn-sm btn-secondary dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Pending
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Active</a></li>
                                <li><a class="dropdown-item" href="#">Pending</a></li>
                                <li><a class="dropdown-item" href="#">Inactive</a></li>
                            </ul>
                        </div>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary me-1" title="Edit User">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" title="Delete User">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>U-003</td>
                    <td>naruto@example.com</td>
                    <td>naruto.hassan</td>
                    <td>Manager</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn-table btn-sm btn-danger dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Inactive
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Active</a></li>
                                <li><a class="dropdown-item" href="#">Pending</a></li>
                                <li><a class="dropdown-item" href="#">Inactive</a></li>
                            </ul>
                        </div>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary me-1" title="Edit User">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" title="Delete User">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>

        </table>
    </div>
</div>
@endsection
