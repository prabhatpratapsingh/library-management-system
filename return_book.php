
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
    <title>Return Book | Library MS</title>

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

        .main {
            margin-left: 260px;
            margin-top: 72px;
            min-height: calc(100vh - 72px);
            padding: 30px;
        }

        .page-heading {
            padding-bottom: 20px;
            margin-bottom: 30px;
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

        /* Form */

        .form-container {
            max-width: 700px;
            margin: auto;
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

        form {
            padding: 28px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            color: #34495e;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input {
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

        input:focus {
            border-color: #269b91;
            background: white;
            box-shadow: 0 0 0 3px rgba(38, 155, 145, 0.10);
        }

        input::placeholder {
            color: #aab3bc;
        }

        .form-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
        }

        button,
        .cancel {
            padding: 12px 22px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }

        .submit {
            background: #183b56;
            color: white;
            border: none;
        }

        .submit:hover {
            background: #269b91;
        }

        .cancel {
            background: white;
            border: 1px solid #dce3e9;
            color: #606b75;
        }

        .cancel:hover {
            background: #f1f3f5;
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
        }

        @media(max-width: 480px) {
            form {
                padding: 20px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .form-buttons {
                flex-direction: column;
            }

            .form-buttons button,
            .form-buttons a {
                text-align: center;
                width: 100%;
            }
        }

        .card,
        .dashboard-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .card:hover,
        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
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

        <a href="manage_students.php">
            <i class="fa-solid fa-users"></i>
            <span>Manage Students</span>
        </a>

        <a href="register_student.php">
            <i class="fa-solid fa-user-plus"></i>
            <span>Register Student</span>
        </a>

        <a href="issue_book.php" class="active">
            <i class="fa-solid fa-circle-arrow-up"></i>
            <span>Issue Book</span>
        </a>

        <a href="return_book.php">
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
            <h1><i class="fa-solid fa-circle-arrow-up"></i> Return Book</h1>
            <p>Return a book to the library.</p>
        </div>

        <div class="form-container">

            <div class="form-header">
                <h2><i class="fa-solid fa-book"></i> Return Book Information</h2>
                <p>Enter the book and student details below.</p>
            </div>

            <form action="return_book_sub.php" method="POST">
                <input type="hidden" id="id" name="id">

                <div class="form-group">
                    <label>Book Name</label>
                    <input type="name" name="Book_name"
                        placeholder="Enter book name" required>

                </div>

                <div class="form-group">
                    <label>Student ID</label>
                    <input type="number" name="student_id"
                        placeholder="Enter student ID" min="1" required>
                </div>

                <div class="form-group">
                    <label>Student Name</label>
                    <input type="name" name="student_name"
                        placeholder="Enter student name" required>
                </div>

                <div class="form-group">
                    <label>Issue Date</label>
                    <input type="date" name="issue_date" required>
                </div>
                <div class="form-group">
                    <label>Due Date</label>
                    <input type="date" name="due_date" required>
                </div>

                <div class="form-group">
                    <label>Return Date</label>
                    <input type="date" name="return_date" required>
                </div>

                <div class="form-buttons">
                    <a href="dashboard.php" class="cancel">Cancel</a>

                    <button type="submit" name="submit" class="submit">
                        <i class="fa-solid fa-paper-plane"></i> Return Book
                    </button>
                </div>

            </form>

        </div>

    </div>

</body>

</html>