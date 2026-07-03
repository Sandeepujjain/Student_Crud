<!DOCTYPE html>
<html>

<head>

    <title>Student CRUD</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTable CSS -->
    <link href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css" rel="stylesheet">

</head>

<body>

    <div class="container mt-5">

        <div class="card">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">Student CRUD</h4>

            </div>

            <div class="card-body">

                <form id="studentForm" method="post">

                    <input type="hidden" id="student_id" name="student_id">

                    <div class="row">

                        <div class="col-md-3">

                            <label>Student Name</label>

                            <input type="text"
                                class="form-control"
                                name="student_name"
                                id="student_name">

                        </div>

                        <div class="col-md-2">

                            <label>Age</label>

                            <input type="number"
                                class="form-control"
                                name="age"
                                id="age">

                        </div>

                        <div class="col-md-3">

                            <label>Contact</label>

                            <input type="text"
                                class="form-control"
                                name="contact"
                                id="contact">

                        </div>

                        <div class="col-md-4">

                            <label>Address</label>

                            <input type="text"
                                class="form-control"
                                name="address"
                                id="address">

                        </div>

                    </div>

                    <div class="mt-4">

                        <button class="btn btn-success"
                            type="submit"
                            id="saveBtn">

                            Save Student

                        </button>

                        <button class="btn btn-secondary"
                            type="reset">

                            Reset

                        </button>

                    </div>

                </form>

            </div>

        </div>

        <br>

        <div class="card">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">

                    Student List

                </h5>

            </div>

            <div class="card-body">

                <table id="studentTable"
                    class="display table table-bordered">

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Name</th>

                            <th>Age</th>

                            <th>Contact</th>

                            <th>Address</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTable -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>







    <script>
        const BASE_URL = "<?= base_url('index.php/'); ?>";
    </script>


    <script>
        $(document).ready(function() {

            loadStudents();

        });

        function loadStudents() {

            $.ajax({

                url: "<?= BASE_URL('index.php/welcome/fetchStudents'); ?>",

                type: "GET",

                dataType: "JSON",

                success: function(response) {
                    console.log(response);

                    $('#studentTable').DataTable({

                        destroy: true,

                        data: response,

                        columns: [

                            {
                                data: 'student_id'
                            },

                            {
                                data: 'student_name'
                            },

                            {
                                data: 'age'
                            },

                            {
                                data: 'contact'
                            },

                            {
                                data: 'address'
                            },

                            {

                                data: null,

                                render: function(data) {

                                    return `

                            <button class="btn btn-primary btn-sm editBtn" data-id="${data.student_id}">

                                Edit

                            </button>

                            <button class="btn btn-danger btn-sm deleteBtn" data-id="${data.student_id}">

                                Delete

                            </button>

                            `;

                                }

                            }

                        ]

                    });

                }

            });

        }


        $('#studentForm').submit(function(e) {

            e.preventDefault();

            var url = BASE_URL + "welcome/saveStudent";

            if ($('#student_id').val() != "") {

                url = BASE_URL + "welcome/updateStudent";

            }

            $.ajax({

                url: url,

                type: "POST",

                data: $('#studentForm').serialize(),

                dataType: "json",

                success: function(response) {

                    if (response.status) {

                        alert(response.message);

                        $('#studentForm')[0].reset();

                        $('#student_id').val('');

                        $('#saveBtn').text('Save Student');

                        loadStudents();

                    } else {

                        alert(response.message);

                    }

                }

            });

        });


        $(document).on('click', '.editBtn', function() {

            var student_id = $(this).data('id');

            $.ajax({

                url: BASE_URL + "welcome/editStudent",

                type: "POST",

                data: {
                    student_id: student_id
                },

                dataType: "json",

                success: function(response) {

                    $('#student_id').val(response.student_id);
                    $('#student_name').val(response.student_name);
                    $('#age').val(response.age);
                    $('#contact').val(response.contact);
                    $('#address').val(response.address);

                    $('#saveBtn').text('Update Student');

                },

                error: function() {

                    alert('Something went wrong.');

                }

            });

        });


        $(document).on('click', '.deleteBtn', function() {

            if (confirm('Are you sure you want to delete this student?')) {

                var student_id = $(this).data('id');

                $.ajax({

                    url: BASE_URL + "welcome/deleteStudent",

                    type: "POST",

                    data: {
                        student_id: student_id
                    },

                    dataType: "json",

                    success: function(response) {

                        alert(response.message);

                        loadStudents();

                    },

                    error: function() {

                        alert('Something went wrong.');

                    }

                });

            }

        });
    </script>







</body>

</html>