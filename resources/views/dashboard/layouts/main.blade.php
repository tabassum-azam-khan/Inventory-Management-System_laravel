<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link href="https://cdn.lineicons.com/5.0/lineicons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ url('dashboard/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('dashboard/assets/img') }}">
    <title>Dashboard</title>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-2 col-sm-3 col-lg-2 bg-dark p-0 d-none d-md-block">
                <div class="sidebar vh-100">
                    <div class="p-2 border-bottom border-secondary-subtle align-items-center">
                        <a class="nav-brand p-1 ms-2" href="{{ url('/') }}">
                            <img src="{{ url('dashboard/assets/img/logo.png') }}" alt="logo">
                            <span class="d-none d-sm-inline ms-2">Promage</span>
                        </a>
                    </div>

                    <!-- Sidebar Menu -->
                    <nav class="nav flex-column p-2 align-content-around d-inline">
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="{{ url('/') }}"><i
                                class="bi bi-grid"></i>
                            <span class="ms-2">Dashboard</span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="{{ url('/user') }}"><i
                                class="bi bi-person"></i>
                            <span class=" ms-2">User </span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3"
                            href="{{ url('/product') }}"><i class="bi bi-box-seam"></i>
                            <span class="ms-2">Product </span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="#"><i
                                class="bi bi-person-raised-hand"></i>
                            <span class="ms-2">Customer </span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="#"><i
                                class="bi bi-layers"></i>
                            <span class=" ms-2">Stock </span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="#"><i
                                class="bi bi-cart4"></i>
                            <span class=" ms-2">Purchase </span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="#"><i
                                class="bi bi-border-width"></i>
                            <span class=" ms-2">Supply</span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="#"><i
                                class="bi bi-shield-fill-exclamation"></i>
                            <span class=" ms-2">Role & Permission</span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="#"><i
                                class="bi bi-cash-stack"></i>
                            <span class=" ms-2">Accounting </span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="#"><i
                                class="bi bi-file-bar-graph"></i>
                            <span class=" ms-2">Report</span></a>
                        <a class="nav-link d-flex text-white align-items-center ms-3 me-3" href="{{ url('/logout') }}"><i
                                class="bi bi-box-arrow-left"></i>
                            <span class=" ms-2">LogOut</span></a>
                    </nav>
                </div>
            </div>

            <!-- Top Nav -->
            <div class="col col-md-9 col-lg-10 p-0 main-content">
                <nav class="navbar border-bottom border-secondary-subtle">
                    <div class="container d-flex align-items-center justify-content-between">
                        <!-- hanburger button -->
                        <button class="btn btn-outline-secondary d-md-none" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                            <i class="bi bi-list fs-3"></i>
                        </button>

                        <!-- Nav Search-->
                        <form class="search-form d-flex" role="search">
                            <input class="form-control search-input" type="search" placeholder="Search"
                                aria-label="Search">
                            <button class="btn search-btn" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>

                        <!-- Profile dropdown -->
                        <div class="dropdown">
                            <a class="btn p-0" href="#" role="button" id="profileDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ url('dashboard/assets/img/user.jpg') }}"
                                    alt="user" class="rounded-circle" style="width: 38px; height: 38px;">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li><a class="dropdown-item" href="#">Settings</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="/logout.html">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>

                <!-- Main Content -->
                <main>
                    @yield('content')
                </main>
            </div>
        </div>


        <!-- OffCanvas part -->
        <div class="offcanvas offcanvas-start" id="offcanvasSidebar">
            <div class="offcanvas-header">
                <a class="nav-brand ms-1 d-flex align-items-center text-white" href="#">
                    <img src="{{ url('dashboard/assets/img/logo.png') }}" style="width: 30px; height: 30px;">
                    <span class="ms-2 fs-5 fw-bold text-black">Promage</span>
                </a>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>

            <div class="offcanvas-body p-0">
                <!-- Sidebar content -->
                <nav class="nav flex-column bg-dark text-white vh-100 p-3">
                    <a class="nav-link text-white align-items-center" href="#"><i class="bi bi-grid"></i>
                        <span class="ms-2">Dashboard</span></a>
                    <a class="nav-link text-white" href="#"><i class="bi bi-person"></i>
                        <span class="ms-2">User</span></a>
                    <a class="nav-link text-white" href="#"><i class="bi bi-box-seam"></i>
                        <span class="ms-2">Product</span></a>
                    <a class="nav-link text-white" href="#"><i class="bi bi-person-raised-hand"></i>
                        <span class="ms-2">Customer</span></a>
                    <a class="nav-link text-white" href="#"><i class="bi bi-layers"></i>
                        <span class="ms-2">Stock</span></a>
                    <a class="nav-link text-white" href="#"><i class="bi bi-cart4"></i>
                        <span class="ms-2">Order</span></a>
                    <a class="nav-link text-white" href="#"><i class="bi bi-border-width"></i>
                        <span class="ms-2">Supply</span></a>
                    <a class="nav-link text-white" href="#"><i class="bi bi-shield-fill-exclamation"></i>
                        <span class="ms-2">Role & Permission</span></a>
                    <a class="nav-link text-white" href="#"><i class="bi bi-cash-stack"></i>
                        <span class="ms-2">Accounting</span></a>
                    <a class="nav-link text-white" href="#"><i class="bi bi-file-bar-graph"></i>
                        <span class="ms-2">Report</span></a>
                </nav>
            </div>
        </div>

        <!-- JS script -->

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="{{ url('dashboard/js/chart1.js') }}"></script>
        <script src="{{ url('dashboard/js/chart2.js') }}"></script>
</body>

</html>
