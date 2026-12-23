<?php
require_once "connection.php";

// $search = trim($_GET['search'] ?? "");
// $searchTerm = "%" . $search . "%";

// $query = "SELECT b.*, GREATEST(b.quantity - COUNT(ib.id), 0) AS available
//           FROM books b
//           LEFT JOIN issued_books ib
//           ON ib.book_name = b.bname AND ib.status = 'Issued'
//           WHERE b.bname LIKE ?
//           OR b.genre LIKE ?
//           OR b.author LIKE ?
//           OR b.publisher LIKE ?
//           GROUP BY b.id
//           ORDER BY b.id ASC";

// $stmt = mysqli_prepare($connection, $query);
// mysqli_stmt_bind_param($stmt, "ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
// mysqli_stmt_execute($stmt);
// $books = mysqli_stmt_get_result($stmt);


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
    <title>Manage Books | Library MS</title>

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

        <a href="manage_books.php" class="active">
            <i class="fa-solid fa-book"></i>
            <span>Manage Books</span>
        </a>

        <a href="add_book.php">
            <i class="fa-solid fa-circle-plus"></i>
            <span>Add Book</span>
        </a>

        <a href="manage_students.php">
            <i class="fa-solid fa-users"></i>
            <span>Manage Students</span>
        </a>

        <a href="register_student.php">
            <i class="fa-solid fa-user-plus"></i>
            <span>Register Student</span>
        </a>

        <a href="manage_issued_books.php" >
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
            <h1><i class="fa-solid fa-book"></i> Manage Books</h1>
            <p>View, search, edit and delete books in your library.</p>
        </div>





        <!-- Search and Add -->

        <div class="top-bar">

            <form method="POST" action="bapi.php" class="search-form">

                <input type="text" id="searchtxt" name="searchvalue"
                    placeholder="Search books...">


                <button type="submit" class="search-btn">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

            </form>

         <a href="add_book.php" class="add-btn">
    <i class="fa-solid fa-plus"></i> Add New Book
</a>

        </div>

        <!-- Books Table -->

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Book Name</th>
                        <th>Genre</th>
                        <th>Author</th>
                        <th>Publisher</th>
                        <th>Quantity </th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="bookTable">



                </tbody>

            </table>

        </div>

    </div>


    <!-- ADD / EDIT BOOK MODAL -->

    <div class="modal fade" id="bookModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered modal-lg">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        <i class="fa-solid fa-book"></i> Edit Book Information
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <form id="submitbooks" method="POST" action="submit_books.php">

                        <input type="hidden" id="id">
                        <input type="hidden" id="editbook">
                        <input type="hidden" id="action1" value="edit">
                        <div class="form-container">

                            <div class="form-header">

                                <h2>
                                    <i class="fa-solid fa-book"></i>
                                    Book Information
                                </h2>

                                <p>Enter the details of the book below.</p>

                            </div>

                            <div class="book-form">

                                <div class="form-group">

                                    <label>Book Name</label>

                                    <input type="text" id="bname" name="bname"
                                        placeholder="Enter book name">

                                </div>

                                <div class="form-group">

                                    <label>Genre</label>

                                    <input type="text" id="genre" name="genre"
                                        placeholder="Enter book genre">

                                </div>

                                <div class="form-group">

                                    <label>Author</label>

                                    <input type="text" id="author"  name="author"
                                        placeholder="Enter author's name">

                                </div>

                                <div class="form-group">

                                    <label>Publisher</label>

                                    <input type="text" id="publisher" name="publisher"
                                        placeholder="Enter publisher name">

                                </div>

                                <div class="form-group">

                                    <label>Quantity</label>

                                    <input type="number" id="quantity" name="quantity"
                                        placeholder="Enter quantity" min="1">

                                </div>

                                <div class="form-buttons">

                                    <button type="button" class="cancel"
                                        data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="button" class="submit" onclick="submitBook(event)">
                                        <i class="fa-solid fa-plus"></i> Edit Book
                                    </button>

                                </div>

                            </form>

                        </div>

                </div>

            </div>

        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $("#searchtxt").on("input", function() {
        loaddata($(this).val());
    });

    function loaddata(searchvalue = "") {
        $.ajax({
            url: "bapi.php",
            method: "POST",
            data: {

                action: "FETCH",
                searchvalue: searchvalue
            }
        }).done(function(data) {
            var old_data = JSON.parse(data);
            var new_data = "";

            old_data.forEach(function(item) {
                new_data += `

                        <tr>
                        
                                <td>${item[0]}</td>
                                <td>${item[1]}</td>
                                <td>${item[2]}</td>
                                <td>${item[3]}</td>
                                <td>${item[4]}</td>
                                <td>${item[5]}</td>
                                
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
            $("#bookTable").html(new_data);

        });
    }
    $(document).ready(function() {
        loaddata();
    });

    function editBook(id) {
         $.ajax({
            url: "bapi.php",
            method: "POST",
            data: {
                action: "Edit",
                id: id
            }

        }).done(function(data){
            var previous_data = JSON.parse(data);
            $("#id").val(previous_data[0][0]);
            $("#bname").val(previous_data[0][1]);
            $("#genre").val(previous_data[0][2]);
            $("#author").val(previous_data[0][3]);
            $("#publisher").val(previous_data[0][4]);
            $("#quantity").val(previous_data[0][5]);
              var modal = new bootstrap.Modal(
            document.getElementById('bookModal')
        );

        modal.show();
        });

      

    }
    function submitBook(event) {
        event.preventDefault();

        var bookData =[
        $("#id").val(),
         $("#bname").val(),
         $("#genre").val(),
         $("#author").val(),
        $("#publisher").val(),
         $("#quantity").val(), 
];
        $.ajax({
            url: "bapi.php",
            method: "POST",
            data: {
                action: "edit",
                bookData: bookData,
                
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
            url: "bapi.php",
            method: "POST",
            data: {
                action: "DELETE",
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
    // $(document).on("click", ".edit-btn", function(){
    //     var id = $(this).data("id");
       

    // });
</script>