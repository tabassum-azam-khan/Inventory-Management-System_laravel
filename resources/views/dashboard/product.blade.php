@extends('dashboard.layouts.main')
@section('content')

<div class="container product-page">
    <div class="d-flex justify-content-between align-items-center my-3 p-1">
        <h4 class="ms-1">Products</h4>
        <button class="btn add-btn px-3" data-bs-toggle="tooltip" title="Add New Product">
            <i class="bi bi-plus-lg"></i> Add New
        </button>
    </div>

    <div class="table-product table-hover">
        <table class="table align-middle">
            <thead class="text-center border-bottom border-secondary">
                <tr>
                    <th>Product ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>P-001</td>
                    <td>Butter Tshirt</td>
                    <td>Clothing</td>
                    <td>50</td>
                    <td>BDT 320</td>
                    <td></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary me-1" title="Edit Product">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" title="Delete Product">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>P-002</td>
                    <td>Earring</td>
                    <td>Accessory</td>
                    <td>30</td>
                    <td>BDT 150</td>
                    <td></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary me-1" title="Edit Product">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" title="Delete Product">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>P-003</td>
                    <td>BT21 Plush</td>
                    <td>Toy</td>
                    <td>20</td>
                    <td>BDT 215</td>
                    <td></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary me-1" title="Edit Product">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" title="Delete Product">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
