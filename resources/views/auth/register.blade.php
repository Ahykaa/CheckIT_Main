<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>CheckIT</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    {{-- Bootstrap-icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous">
    </script>
    <!-- Custom styles for this template-->
    <link href="css/styles2.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <a href="/" class="back-link"><i class="bi bi-arrow-left-square-fill"></i></a>
                <!-- Nested Row within Card Body -->
                <div class="row">

                    <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                            </div>
                            @if (session('success') && session('form') === 'register')
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            <form class="user" method="POST" action="{{ route('register') }}">
                                @csrf



                                <small>
                                    Complete the mandatory fields indicated by an asterisk (*)</small>
                                <div class="form-group row">

                                    <div class="col-sm-6 mb-3 mb-sm-0">

                                        <input type="text"
                                            class="form-control form-control-register @error('name') is-invalid @enderror"
                                            name="firstName" value="{{ old('firstName') }}" required id="firstName"
                                            autocomplete="firstName" autofocus placeholder="First Name*">
                                        @error('fistName')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text"
                                            class="form-control form-control-register @error('name') is-invalid @enderror"
                                            name="middleName" value="{{ old('middleName') }}" id="middleName"
                                            autocomplete="middleName" autofocus placeholder="Middle Name">
                                        @error('middleName')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text"
                                            class="form-control form-control-register @error('name') is-invalid @enderror"
                                            name="lastName" value="{{ old('lastName') }}" required
                                            autocomplete="lastName" autofocus id="lastName" placeholder="Last Name*">
                                        @error('lastName')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text"
                                            class="form-control form-control-register @error('name') is-invalid @enderror"
                                            name="suffix" value="{{ old('suffix') }}" id="suffix"
                                            autocomplete="suffix" autofocus placeholder="Suffix">
                                        @error('suffix')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <select
                                            class="form-select form-control-register @error('gender') is-invalid @enderror"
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
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text"
                                            class="form-control form-control-register @error('idNum') is-invalid @enderror"
                                            name="idNum" value="{{ old('idNum') }}" required autocomplete="idNum"
                                            pattern="[89]\d{5}" id="idNum" placeholder="School ID*">
                                        @error('idNum')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group">
                                    <small>Active Email Address.</small>
                                    <input id="email" type="email"
                                        class="form-control form-control-register @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required autocomplete="email"
                                        placeholder="Email Address*">


                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group row">
                                    <small>Password must be at least 8 characters long and contain an uppercase letter
                                        or
                                        special character.</small>
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input id="password" type="password"
                                            class="form-control form-control-register @error('password') is-invalid @enderror"
                                            name="password" required autocomplete="new-password"
                                            placeholder="Password*">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input id="password-confirm" type="password"
                                            class="form-control form-control-register" name="password_confirmation"
                                            required autocomplete="new-password" placeholder="Confirm Password*">
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <div class="col-sm-3 mb- mb-sm-0">
                                        <select
                                            class="form-select form-control-register {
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

                                    <div class="col-sm-5 mb-3 mb-sm-0">
                                        <select class="form-select form-control-register" id="department_name"
                                            name="department_name" required>
                                            <option value="" selected disabled>Select Department*</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->deptName }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('department_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-4 mb-3 mb-sm-0">
                                        <select
                                            class="form-select form-control-register course-select @error('course_name') is-invalid @enderror"
                                            name="course_name" required id="course_name" disabled>
                                            <option value="" selected disabled>Select Course*</option>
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

                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    {{ __('Register') }}

                                </button>


                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="forgot-password.html">Forgot Password?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href={{ __('login') }}>Already have an account? Login!</a>

                            </div>
                        </div>
                    </div>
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
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!--Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!--Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>
