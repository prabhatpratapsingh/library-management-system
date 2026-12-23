<?php
require_once "connection.php";
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students | Library MS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f5f9;
        }

        /* Navbar */

        .navbar {
            height: 72px;
            background: #212529;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 10;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .logout {
            color: white;
            text-decoration: none;
            border: 1px solid #aaa;
            padding: 9px 13px;
            border-radius: 6px;
        }

        /* Sidebar */

        .sidebar {
            position: fixed;
            top: 72px;
            left: 0;
            width: 260px;
            height: calc(100vh - 72px);
            background: #212529;
            padding: 25px 12px;
            overflow-y: auto;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 15px 16px;
            margin-bottom: 7px;
            color: #e5e5e5;
            text-decoration: none;
            font-size: 16px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .sidebar a i {
            width: 22px;
            font-size: 18px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #343a40;
            color: white;
        }

        /* Main */

        .main {
            margin-left: 260px;
            margin-top: 72px;
            min-height: calc(100vh - 72px);
            padding: 30px;
        }

        .page-heading {
            padding-bottom: 20px;
            margin-bottom: 25px;
            border-bottom: 1px solid #e0e3e7;
        }

        .page-heading h1 {
            font-size: 29px;
            color: #252a30;
        }

        .page-heading p {
            color: #89939d;
            font-size: 14px;
            margin-top: 8px;
        }

        /* Top Bar */

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .search-form {
            display: flex;
            gap: 8px;
            max-width: 450px;
            width: 100%;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 12px 15px;
            border: 1px solid #dce3e9;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        .search-form input:focus {
            border-color: #269b91;
        }

        .search-btn {
            background: #183b56;
            color: white;
            border: none;
            padding: 0 17px;
            border-radius: 7px;
            cursor: pointer;
        }

        .add-btn {
            background: #269b91;
            color: white;
            border: none;
            padding: 12px 17px;
            border-radius: 7px;
            white-space: nowrap;
            cursor: pointer;
            text-decoration: none;
        }

        /* Table */

        .table-container {
            background: white;
            border: 1px solid #e5e8ec;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #183b56;
            color: white;
            padding: 16px 13px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f2;
            color: #34495e;
            font-size: 14px;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .quantity {
            font-weight: bold;
            color: #23834e;
        }

        /* Action Buttons */

        .actions {
            display: flex;
            gap: 8px;
        }

        .edit-btn,
        .delete-btn {
            padding: 8px 11px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .edit-btn {
            background: #e3efff;
            color: #2563a6;
        }

        .delete-btn {
            background: #ffe5e5;
            color: #dc3545;
        }

        /* Messages */

        .message {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 18px;
            background: #fff3cd;
            color: #856404;
        }

        .success {
            background: #dff5e8;
            color: #23834e;
        }

        /* Modal Form Design */

        .modal-content {
            background: #f4f5f9;
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }

        .modal-header {
            padding: 20px 25px;
            border-bottom: none;
        }

        .modal-title {
            font-size: 22px;
            font-weight: bold;
            color: #252a30;
        }

        .modal-body {
            padding: 10px 25px 25px;
        }

        .form-container {
            width: 100%;
            background: white;
            border: 1px solid #e5e8ec;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .form-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e7e9ed;
        }

        .form-header h2 {
            font-size: 19px;
            color: #252a30;
        }

        .form-header h2 i {
            color: #269b91;
            margin-right: 8px;
        }

        .form-header p {
            color: #89939d;
            font-size: 13px;
            margin-top: 7px;
        }

        .book-form {
            padding: 28px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            color: #34495e;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dce3e9;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            color: #252a30;
            background: #fafbfc;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #269b91;
            background: white;
            box-shadow: 0 0 0 3px rgba(38, 155, 145, 0.10);
        }

        .form-group input::placeholder {
            color: #aab3bc;
        }

        .form-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
        }

        .form-buttons button {
            padding: 12px 22px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .submit {
            background: #183b56;
            color: white;
            border: none;
        }

        .cancel {
            background: white;
            border: 1px solid #dce3e9;
            color: #606b75;
        }

        /* Responsive */

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .sidebar a {
                justify-content: center;
                padding: 15px 5px;
            }

            .sidebar a span {
                display: none;
            }

            .sidebar a i {
                width: auto;
            }

            .main {
                margin-left: 70px;
                padding: 25px 15px;
            }

            .brand {
                font-size: 18px;
            }

            .top-bar {
                align-items: stretch;
                flex-direction: column;
            }

            .search-form {
                max-width: none;
            }
        }

        @media(max-width: 480px) {
            .page-heading h1 {
                font-size: 23px;
            }

            .book-form {
                padding: 20px;
            }

            .form-buttons {
                flex-direction: column;
            }

            .form-buttons button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->

    <div class="navbar">
        <div class="brand">
            <i class="fa-solid fa-book-open"></i> Library MS
        </div>

        <div class="nav-right">
            <span><i class="fa-solid fa-circle-user"></i> Admin</span>

            <a href="logout.php" class="logout">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </div>

    <!-- Sidebar -->

    <div class="sidebar">

        <a href="dashboard.php">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>

        <a href="manage_books.php">
            <i class="fa-solid fa-book"></i>
            <span>Manage Books</span>
        </a>

        <a href="add_book.php">
            <i class="fa-solid fa-circle-plus"></i>
            <span>Add Book</span>
        </a>

        <a href="manage_students.php" class="active">
            <i class="fa-solid fa-users"></i>
            <span>Manage Students</span>
        </a>

        <a href="register_student.php">
            <i class="fa-solid fa-user-plus"></i>
            <span>Register Student</span>
        </a>

        <a href="manage_issued_books.php">
            <i class="fa-solid fa-book-open"></i>
            <span>Issued Books</span>
        </a>

        <a href="return_book_status.php">
            <i class="fa-solid fa-circle-arrow-down"></i>
            <span>Return Book</span>
        </a>

        <a href="reports.php">
            <i class="fa-solid fa-chart-column"></i>
            <span>Reports</span>
        </a>

    </div>

    <!-- Main Content -->

    <div class="main">

        <div class="page-heading">
            <h1><i class="fa-solid fa-users"></i> Manage Students</h1>
            <p>View, search, edit and delete students in your library.</p>
        </div>

        <!-- Search and Add -->

        <div class="top-bar">

            <form method="POST" action="sapi.php" class="search-form">

                <input type="text" id="searchtxt" name="searchvalue"
                    placeholder="Search students...">

                <button type="submit" class="search-btn">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

            </form>

            <a href="register_student.php" class="add-btn">
                <i class="fa-solid fa-plus"></i> Add New Student
            </a>

        </div>

        <!-- Students Table -->

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="studentTable">

                </tbody>

            </table>

        </div>

    </div>


    <!-- EDIT STUDENT MODAL -->

    <div class="modal fade" id="studentModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered modal-lg">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        <i class="fa-solid fa-user-graduate"></i> Edit Student Information
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <form id="submitstudents" method="POST" action="submit_students.php">

                        <input type="hidden" id="id" name="id">
                        <input type="hidden" id="editstudent" name="editstudent">
                        <input type="hidden" id="action1" name="action1" value="edit">

                        <div class="form-container">

                            <div class="form-header">

                                <h2>
                                    <i class="fa-solid fa-user-graduate"></i>
                                    Student Information
                                </h2>

                                <p>Enter the details of the student below.</p>

                            </div>

                            <div class="book-form">

                                <div class="form-group">

                                    <label>Student Name</label>

                                    <input type="text" id="sname" name="sname"
                                        placeholder="Enter student name">

                                </div>

                                <div class="form-group">

                                    <label>Email</label>

                                    <input type="email" id="email" name="email"
                                        placeholder="Enter student email">

                                </div>

                                <div class="form-group">

                                    <label>Phone</label>

                                    <input type="text" id="mobile" name="mobile"
                                        placeholder="Enter phone number">

                                </div>

                                <div class="form-group">

                                    <label>Course</label>

                                    <input type="text" id="department" name="department"
                                        placeholder="Enter student department">

                                </div>

                                <div class="form-group">

                                    <label>Password</label>

                                    <input type="text" id="password" name="password"
                                        placeholder="Enter student password">

                                </div>

                                <div class="form-buttons">

                                    <button type="button" class="cancel"
                                        data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="button" class="submit" onclick="submitStudent(event)">
                                        <i class="fa-solid fa-user-pen"></i> Edit Student
                                    </button>

                                </div>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>

</html>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    $("#searchtxt").on("input", function(){
        loaddata($(this).val());
    });

    function loaddata(searchvalue =""){
        $.ajax({
            url: "sapi.php",
            method: "POST",
            data: {
                action: "fetch",
                searchvalue: searchvalue
            }
        }).done(function(data){
            var old_data = JSON.parse(data);
            var new_data = "";
            old_data.forEach(function(item){
                new_data +=`
                  <tr>
                        
                                <td>${item[0]}</td>
                                <td>${item[1]}</td>
                                <td>${item[2]}</td>
                                <td>${item[3]}</td>
                                <td>${item[4]}</td>
                                
                                
                                <td>
                                   <button class="edit-btn" onclick="editBook(${item[0]})">
                                 <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                    <button class="delete-btn" data-id="${item[0]}">
    <i class="fa-solid fa-trash"></i> Deletes
</button>
                                </td>
                        </tr>
                        `;
            });
            $("#studentTable").html(new_data);

        });
    }
     $(document).ready(function() {
        loaddata();
    });





     function editBook(id) {
         $.ajax({
            url: "sapi.php",
            method: "POST",
            data: {
                action: "Edit",
                id: id
            }

        }).done(function(data){
            var previous_data = JSON.parse(data);
            $("#id").val(previous_data[0][0]);
            $("#sname").val(previous_data[0][1]);
            $("#email").val(previous_data[0][2]);
            $("#department").val(previous_data[0][3]);
            $("#mobile").val(previous_data[0][4]);
            $("#password").val(previous_data[0][5]);
              var modal = new bootstrap.Modal(
            document.getElementById('studentModal')
        );

        modal.show();
        });

      

    }
    function submitStudent(event) {
        event.preventDefault();

        var studentData =[
        $("#id").val(),
         $("#sname").val(),
         $("#email").val(),
         $("#department").val(),
        $("#mobile").val(),
         $("#password").val(), 
];
        $.ajax({
            url: "sapi.php",
            method: "POST",
            data: {
                action: "edit",
                studentData: studentData,
                
            }
        }).done(function(data) {
            var old_data = JSON.parse(data);
            if (old_data.status == 1) {
                Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Your data has been updated",
                    confirmButtonText: "GREAT",
                    
                }).then((result) => {
                    location.reload();
                });
            }

        });

    }




    $(document).on("click", ".delete-btn", function() {
        var id = $(this).data("id");
        $.ajax({
            url: "sapi.php",
            method: "POST",
            data: {
                action: "delete",
                id: id
            }
        }).done(function(data) {
            var old_data = JSON.parse(data);
            if (old_data.status == 1) {
                Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Your data has been deleted",
                    confirmButtonText: "GREAT",
                    
                }).then((result) => {
                    location.reload();
                });
            }

        });
});
</script>