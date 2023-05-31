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
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom styles for this template-->
    <link href="{{ asset('css/styles2.css') }}" rel="stylesheet">


    {{-- Boostrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">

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
                <div class="sidebar-brand-icon rotate-n-15">

                    <i class="fas fa-laugh-wink"></i>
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

            <!-- Heading -->
            <div class="sidebar-heading">
                Admin
            </div>

            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('manageRole') }}">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Manage User</span>
                </a>
            </li>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('manageUser') }}">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Student Information</span>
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
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Activity
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('event') }}">
                    <i class="fas fa-fw fa-calendar-plus"></i>
                    <span>Event</span>
                </a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('fines') }}">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Fines</span></a>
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
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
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
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                    </div>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold bc-green">Student Enrolled</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Total Student</th>
                                            <th>Allied Health</th>
                                            <th>Arts & Sciences and Business Management & Education</th>
                                            <th>Bachelor of Science in Nursing</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $users->where('role', 'student')->count() }} - Student Enrolled</td>
                                            <td>{{ $users->where('role', 'student')->where('department_name', 1)->count() }}
                                                - Student Enrolled</td>
                                            <td>{{ $users->where('role', 'student')->where('department_name', 2)->count() }}
                                                - Student Enrolled</td>
                                            <td>{{ $users->where('role', 'student')->where('department_name', 3)->count() }}
                                                - Student Enrolled</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Events Details --}}
                    <div class="row">
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h5 class="m-0 font-weight-bold bc-green">Upcoming Event</h5>
                                </div>
                                <!-- Upcoming Event -->
                                <div class="card-body" id="upcoming-events">
                                    @if (count($upcomingEvents) > 0)
                                        @foreach ($upcomingEvents as $event)
                                            <p>Event Name: {{ $event->eventName }}</p>
                                            <p>Event Venue: {{ $event->eventVenue }}</p>
                                            <p>Date: {{ $event->eventDate }}</p>
                                            <p>Time: {{ \Carbon\Carbon::parse($event->eventTimeStart)->format('h:i A') }} -
                                                {{ \Carbon\Carbon::parse($event->eventTimeEnd)->format('h:i A') }}</p>
                                        @endforeach
                                    @else
                                        <p>No upcoming events found.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h5 class="m-0 font-weight-bold bc-green">Ongoing Event</h5>
                                </div>
                                <!-- Ongoing Event -->
                                <div class="card-body" id="ongoing-event">
                                    @if ($ongoingEvent)
                                        <p>Event Name: {{ $ongoingEvent->eventName }}</p>
                                        <p>Event Venue: {{ $ongoingEvent->eventVenue }}</p>
                                        <p>Date: {{ $ongoingEvent->eventDate }}</p>
                                        <p>Time: {{ \Carbon\Carbon::parse($ongoingEvent->eventTimeStart)->format('h:i A') }} -
                                            {{ \Carbon\Carbon::parse($ongoingEvent->eventTimeEnd)->format('h:i A') }}</p>
                                    @else
                                        <p>No ongoing events.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h5 class="m-0 font-weight-bold bc-green">Recent Event</h5>
                                </div>
                                <!-- Recent Event -->
                                <div class="card-body" id="recent-event">
                                    @if (!empty($recentEvents))
                                        @foreach ($recentEvents as $event)
                                            <p>Event Name: {{ $event->eventName }}</p>
                                            <p>Event Venue: {{ $event->eventVenue }}</p>
                                            <p>Date: {{ $event->eventDate }}</p>
                                            <p>Time: {{ \Carbon\Carbon::parse($event->eventTimeStart)->format('h:i A') }} -
                                                {{ \Carbon\Carbon::parse($event->eventTimeEnd)->format('h:i A') }}</p>
                                        @endforeach
                                    @else
                                        <p>No recent event found.</p>
                                    @endif
                                </div>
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


        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            // Function to fetch the latest event data
            function fetchEvents() {
                $.ajax({
                    url: '{{ route('admin.events') }}',
                    method: 'GET',
                    success: function(response) {
                        // Update the upcoming events container with the latest data
                        $('#upcoming-events').html(response.upcomingEvents);

                        // Update the ongoing event container with the latest data
                        $('#ongoing-event').html(response.ongoingEvent);

                        // Check if the recent events have changed
                        if (response.recentEvents.length > 0) {
                            var newestEvent = response.recentEvents[0]; // Assuming the newest event is at index 0

                            // Get the current date and time
                            var currentDateTime = new Date();

                            // Convert the event date and time to JavaScript Date objects
                            var eventDateTime = new Date(newestEvent.eventDate + ' ' + newestEvent.eventTimeEnd);

                            // Compare the event's date and time with the current date and time
                            if (eventDateTime >= currentDateTime) {
                                // If the event's date and time are equal to or greater than the current date and time,
                                // update the recent event container with the latest data
                                $('#recent-event').html(response.recentEvents);
                            }
                        }
                    },
                    error: function() {
                        console.log('Error fetching event data.');
                    }
                });
            }
        </script>


        <!-- Bootstrap core JavaScript-->
        <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

        <!-- Core plugin JavaScript-->
        <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

        <!-- Custom scripts for all pages-->
        <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

        <!-- Page level plugins -->
        <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>


        <!-- Page level custom scripts -->
        <script src="{{ asset('js/demo/datatables-demo.js') }}"></script>


</body>

</html>
