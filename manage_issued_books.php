



<?php
require_once("connection.php");

session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// // Search functionality
// $search = "";

// if (isset($_GET['search'])) {
//     $search = trim($_GET['search']);
// }

// if ($search != "") {

//     $query = "SELECT * FROM issued_books
//               WHERE book_name LIKE ?
//               OR student_name LIKE ?
//               OR student_id LIKE ?
//               ORDER BY id DESC";

//     $stmt = mysqli_prepare($connection, $query);

//     $searchTerm = "%" . $search . "%";

//     mysqli_stmt_bind_param(
//         $stmt,
//         "sss",
//         $searchTerm,
//         $searchTerm,
//         $searchTerm
//     );

//     mysqli_stmt_execute($stmt);
//     $result = mysqli_stmt_get_result($stmt);

// } else {

    $query = "SELECT * FROM issued_books ORDER BY id ASC";
    $result = mysqli_query($connection, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Issued Books | Library MS</title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
            padding: 0 25px;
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

        /* Main Content */

        .main {
            margin-left: 260px;
            margin-top: 72px;
            min-height: calc(100vh - 72px);
            padding: 40px;
        }

        .page-heading {
            padding-bottom: 45px;
            margin-bottom: 30px;
            border-bottom: 1px solid #e0e3e7;
        }

        .page-heading h1 {
            font-size: 32px;
            color: #252a30;
        }

        .page-heading p {
            color: #89939d;
            font-size: 16px;
            margin-top: 10px;
        }

        /* Search */

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .search-form {
            display: flex;
            gap: 10px;
            flex: 1;
            max-width: 650px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 17px 20px;
            border: 1px solid #dce3e9;
            border-radius: 10px;
            outline: none;
            font-size: 16px;
        }

        .search-btn {
            background: #183b56;
            color: white;
            border: none;
            padding: 0 25px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 18px;
        }

        .search-btn:hover {
            background: #269b91;
        }

        .issue-btn {
            background: #269b91;
            color: white;
            padding: 17px 23px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .issue-btn:hover {
            background: #183b56;
        }

        /* Table */

        .table-container {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            border: 1px solid #e5e8ec;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        thead {
            background: #183b56;
            color: white;
        }

        th {
            padding: 22px 18px;
            text-align: left;
            font-size: 16px;
            white-space: nowrap;
        }

        td {
            padding: 20px 18px;
            color: #34495e;
            border-bottom: 1px solid #e7e9ed;
            font-size: 15px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .status {
            background: #e0f5ef;
            color: #16836c;
            padding: 7px 12px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
        }

        .return-btn {
            display: inline-block;
            background: #fff0e0;
            color: #d97706;
            padding: 9px 13px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .return-btn:hover {
            background: #f59e0b;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #89939d;
            font-size: 16px;
        }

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

            .page-heading h1 {
                font-size: 25px;
            }

        }

        @media(max-width: 480px) {

            .top-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .search-form {
                width: 100%;
            }

            .issue-btn {
                text-align: center;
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

            <span>
                <i class="fa-solid fa-circle-user"></i> Admin
            </span>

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

        <a href="manage_students.php">
            <i class="fa-solid fa-users"></i>
            <span>Manage Students</span>
        </a>

        <a href="register_student.php">
            <i class="fa-solid fa-user-plus"></i>
            <span>Register Student</span>
        </a>

        <!-- <a href="issue_book.php">
            <i class="fa-solid fa-circle-arrow-up"></i>
            <span>Issue Book</span>
        </a> -->

       

        <a href="manage_issued_books.php" class="active">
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

            <h1>
                <i class="fa-solid fa-book-open"></i>
                Manage Issued Books
            </h1>

            <p>
                View and search all books issued to registered students.
            </p>

        </div>


        <!-- Search Bar -->

        <div class="top-bar">

            <form method="GET" class="search-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Search by book name, student name or ID..."
                    
                >

                <button type="submit" class="search-btn">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

            </form>

            <a href="issue_book.php" class="issue-btn">
                <i class="fa-solid fa-plus"></i>
                Issue New Book
            </a>

        </div>


        <!-- Issued Books Table -->

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Book Name</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <!-- <th>Status</th>
                        <th>Action</th> -->
                    </tr>

                </thead>

                <tbody>

                    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>
                                    <?php echo ($row['id']); ?>
                                </td>

                                <td>
                                    <?php echo ($row['book_name']); ?>
                                </td>

                                <td>
                                    <?php echo ($row['student_id']); ?>
                                </td>

                                <td>
                                    <?php echo ($row['student_name']); ?>
                                </td>

                                <td>
                                    <?php echo ($row['issue_date']); ?>
                                </td>

                                <td>
                                    <?php echo ($row['due_date']); ?>
                                </td>

                                

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="8" class="empty">
                                <i class="fa-solid fa-book-open"></i>
                                No issued books found.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>
