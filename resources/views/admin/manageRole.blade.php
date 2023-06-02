<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>CheckIT</title>
    </title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom styles for this template-->
    <link href="{{ asset('css/styles2.css') }}" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon ">

                    {{-- <i class="fas fa-laugh-wink"></i> --}}
                    <img src="{{ asset('assets/img/CheckIT.png') }}" alt="Logo" class="logo">
                </div>
                <div class="sidebar-brand-text mx-2">CheckIT</div>

            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            {{-- <!-- Heading -->
            <div class="sidebar-heading">
                Admin
            </div> --}}
            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('manageUser') }}">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Student</span>
                </a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('fines') }}">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Fines</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('event') }}">
                    <i class="fas fa-fw fa-calendar-plus"></i>
                    <span>Event</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('manageRole') }}">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Manage User</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('departmentCourse') }}">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Department & Course</span>
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('activityLog') }}">
                    <i class="fas fa-fw fa-history"></i>
                    <span>Activity Log</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            {{-- Incase if search bar --}}
                            <div class="input-group-append">

                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">

                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span
                                    class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->firstName . ' ' . Auth::user()->lastName }}</span>
                                <i class="fa-solid fa-user"></i>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">

                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>

                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal"
                                    data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-sm-flex-align-item-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Manage User</h1>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold bc-green">Create Officer Account</h5>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('getmanageRole') }}">
                                @csrf

                                <div class="form-group row">
                                    <div class="col-sm-4">
                                        <input type="text"
                                            class="form-control form-control-user
                                        @error('name') is-invalid @enderror"
                                            name="firstName" value="{{ old('firstName') }}" required id="firstName"
                                            autocomplete="firstName" autofocus placeholder="First Name*">
                                        @error('fistName')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="text"
                                            class="form-control form-control-user @error('name') is-invalid @enderror"
                                            name="lastName" value="{{ old('lastName') }}" required
                                            autocomplete="lastName" autofocus id="lastName"
                                            placeholder="Last Name*">
                                        @error('lastName')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-4">
                                        <input type="email"
                                            class="form-control form-control-user @error('email') is-invalid @enderror"
                                            name="email" value="{{ old('email') }}" required autocomplete="email"
                                            placeholder="Email Address*">

                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-4">
                                        <input
                                            class="form-control form-control-user @error('idNum') is-invalid @enderror"
                                            name="idNum" value="{{ old('idNum') }}" required autocomplete="idNum"
                                            pattern="[89]\d{5}" id="idNum" placeholder="Admin ID*">
                                        @error('idNum')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-4">
                                        <input id="password" type="password"
                                            class="form-control form-control-user @error('password') is-invalid @enderror"
                                            name="password" required autocomplete="new-password"
                                            placeholder="Password*">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-4">
                                        <select
                                            class="form-control form-control-user @error('gender') is-invalid @enderror"
                                            name="gender" required id="gender" aria-label="Gender">
                                            <option value="" selected disabled>Select Gender</option>
                                            <option value="female">Female</option>
                                            <option value="male">Male</option>
                                        </select>
                                        @error('gender')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-4">
                                        <select
                                            class="form-control form-control-user 
                                                @error('yrlvl') is-invalid @enderror"
                                            name="yrlvl" required id="yrlvl" aria-label="yrlvl">
                                            <option value="" selected disabled>Year Level*</option>
                                            <option value="1st">1st Year</option>
                                            <option value="2nd">2nd Year</option>
                                            <option value="3rd">3rd Year</option>
                                            <option value="4th">4th Year</option>
                                        </select>
                                        @error('yrlvl')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-4">
                                        <select class="form-control form-control-user" id="department_name"
                                            name="department_name" required>
                                            <option value="" selected disabled>Select Department*
                                            </option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">
                                                    {{ $department->deptName }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('department_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-4">
                                        <select
                                            class="form-control form-control-user @error('course_name') is-invalid @enderror"
                                            name="course_name" required id="course_name" disabled>
                                            <option value="" selected disabled>Select Course*
                                            </option>
                                            @foreach ($courses as $course)
                                                <option value="{{ $course->id }}"
                                                    data-department="{{ $course->department_id }}">
                                                    {{ $course->courseName }}</option>
                                            @endforeach
                                        </select>
                                        @error('course_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <select
                                            class="form-control form-control-user @error('role') is-invalid @enderror"
                                            name="role" required id="role" aria-label="role">
                                            <option value="" selected disabled>Select Role</option>
                                            <option value="admin">Admin</option>
                                        </select>
                                    </div>

                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <select
                                            class="form-control form-control-user @error('position') is-invalid @enderror"
                                            id="position" name="position" required aria-label="position">
                                            <option value="" selected disabled>Select Position</option>
                                            <option value="president">President</option>
                                            <option value="treasurer">Treasurer</option>
                                            <option value="auditor">Auditor</option>
                                            <option value="other">Other SSC Position</option>
                                        </select>
                                        @error('position')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                </div>


                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    {{ __('Register') }}
                                </button>
                                <a href="#" class="btn btn-cancel btn-user btn-block">
                                    Cancel
                                </a>
                            </form>
                        </div>
                    </div>

                    {{-- Officer Account Information --}}
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold bc-green">Officer Information</h5>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <th>Name</th>
                                        <th>Officer Position</th>
                                        <th>ID Number</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            @if ($user->role === 'admin')
                                                <tr>
                                                    <td class="small-name">{{ $user->firstName }}
                                                        {{ $user->lastName }}</td>
                                                    <td class="small-name">{{ $user->position }}</td>
                                                    <td>{{ $user->idNum }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- End of Main Content -->

                <!-- Footer -->
                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Copyright &copy; 3rd Year BSIT</span>
                        </div>
                    </div>
                </footer>
                <!-- End of Footer -->

            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- Logout Modal-->
        <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                            style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Get the department select element
            const departmentSelect = document.querySelector('#department_name');

            // Get the course select element
            const courseSelect = document.querySelector('#course_name');

            // Store the original course options for later use
            const originalCourses = [...courseSelect.options];

            // Listen for changes to the department select element
            departmentSelect.addEventListener('change', () => {
                // Get the selected department id
                const departmentId = departmentSelect.value;

                // Filter the course options by department id
                const filteredCourses = originalCourses.filter((option) => {
                    return option.getAttribute('data-department') === departmentId || option.value === '';
                });

                // Clear the current course options
                courseSelect.innerHTML = '';

                // Add the filtered course options to the select element
                filteredCourses.forEach((option) => {
                    courseSelect.appendChild(option);
                });

                // Enable or disable course select based on whether a department has been selected
                courseSelect.disabled = departmentId === '';

                // Reset the course select value
                courseSelect.selectedIndex = 0;
            });

            // Set the original course options as disabled by default
            courseSelect.disabled = true;
        </script>
        <!-- Bootstrap core JavaScript-->
        <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

        <!-- Core plugin JavaScript-->
        <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

        <!-- Custom scripts for all pages-->
        <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

        <!-- Page level plugins -->
        <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>


        <!-- Page level custom scripts -->
        <script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
        <script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>
        <script src="{{ asset('js/demo/datatables-demo.js') }}"></script>

</body>

</html>
