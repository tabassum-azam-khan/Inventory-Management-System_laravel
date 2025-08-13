@extends('dashboard.layouts.main')
@section('content')

  <div class="container">
        <div class="row g-2 my-2">
            <h4 class="px-2">Dashboard</h4>
            <!-- Total Sale -->
            <div class="col-md-3">
                <div class="card h-100 p-4">
                    <div class="card-icon bg-c1"><i class="bi bi-bar-chart-line-fill"></i></div>
                    <p class="text-muted mb-1">This Week's Revenue</p>
                    <h3>৳ 53,989</h3>
                    <span class="text-success fw-semibold"><i class="bi bi-arrow-up-right"></i>12%
                    </span>
                </div>
            </div>
            <!-- Low Stock Alert -->
            <div class="col-md-3">
                <div class="card h-100 p-4">
                    <div class="card-icon bg-c2 text-warning"><i class="bi bi-box-seam"></i></div>
                    <p class="text-muted mb-1">Low Stock Items</p>
                    <h3>45</h3>
                    <span class="text-danger fw-semibold"><i class="bi bi-arrow-down-right"></i>
                        7%</span>
                </div>
            </div>
            <!-- Pending Orders -->
            <div class="col-md-3">
                <div class="card h-100 p-4">
                    <div class="card-icon bg-c3 text-danger"><i class="bi bi-clock-history"></i></div>
                    <p class="text-muted  mb-1">Pending Orders</p>
                    <h3>32</h3>
                    <span class="text-warning fw-semibold"><i class="bi bi-arrow-clockwise"></i>
                        4%</span>
                </div>
            </div>
            <!-- Total Orders -->
            <div class="col-md-3">
                <div class="card h-100 p-4">
                    <div class="card-icon bg-c4 text-info"><i class="bi bi-basket3-fill"></i></div>
                    <p class="text-muted  mb-1">Total Orders</p>
                    <h3>1,256</h3>
                    <span class="text-primary fw-semibold"><i class="bi bi-arrow-up"></i>
                        9%</span>
                </div>
            </div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-xl-8 col-lg-7">
                <div class="chart h-100 p-4">
                    <h5>Monthly Sales</h5>
                    <canvas id="monthlySalesChart"></canvas>
                </div>
            </div>
            <div class="col-xl-4 col-lg-5 ">
                <div class="chart p-4">
                    <h5 class="text-center p-2 mb-4">Order Status</h5>
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!-- table -->
    <div class="container-table">
        <div class="row p-3">
            <div class="col-12">
                <h5 class="p-2 ">Recent Orders</h5>
                <table class="table table-hover align-middle">
                    <thead class="border-bottom border-secondary-subtle fw-bold">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer ID</th>
                            <th>Customer Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#101</td>
                            <td>C-302</td>
                            <td>Tokito Muichiro</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn-table btn-sm btn-primary dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Delivered
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Delivered</a></li>
                                        <li><a class="dropdown-item" href="#">Pending</a></li>
                                        <li><a class="dropdown-item" href="#">Shipped</a></li>
                                        <li><a class="dropdown-item" href="#">Cancelled</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#102</td>
                            <td>C-502</td>
                            <td>Fahima Akter</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn-table btn-sm btn-secondary dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Pending
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Delivered</a></li>
                                        <li><a class="dropdown-item" href="#">Pending</a></li>
                                        <li><a class="dropdown-item" href="#">Shipped</a></li>
                                        <li><a class="dropdown-item" href="#">Cancelled</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#108</td>
                            <td>C-409</td>
                            <td>Suity Rahman</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn-table btn-sm btn-danger dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Cancelled
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Delivered</a></li>
                                        <li><a class="dropdown-item" href="#">Pending</a></li>
                                        <li><a class="dropdown-item" href="#">Shipped</a></li>
                                        <li><a class="dropdown-item" href="#">Cancelled</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#111</td>
                            <td>C-709</td>
                            <td>Naruto Hassan</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn-table btn-sm btn-success dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Shipped
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Delivered</a></li>
                                        <li><a class="dropdown-item" href="#">Pending</a></li>
                                        <li><a class="dropdown-item" href="#">Shipped</a></li>
                                        <li><a class="dropdown-item" href="#">Cancelled</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
