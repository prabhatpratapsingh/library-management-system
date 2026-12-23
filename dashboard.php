
<?php
require_once "connection.php";

$booksQuery = mysqli_query($connection, "SELECT COALESCE(SUM(quantity), 0) AS total FROM books");
$totalBooks = mysqli_fetch_assoc($booksQuery)['total'];

$studentsQuery = mysqli_query($connection, "SELECT COUNT(*) AS total FROM students");
$totalStudents = mysqli_fetch_assoc($studentsQuery)['total'];

$issuedQuery = mysqli_query($connection, "SELECT COUNT(*) AS total FROM issued_books WHERE status = 'Issued'");
$totalIssued = mysqli_fetch_assoc($issuedQuery)['total'];

$returnedQuery = mysqli_query($connection, "SELECT COUNT(*) AS total FROM issued_books WHERE status = 'Returned'");
$totalReturned = mysqli_fetch_assoc($returnedQuery)['total'];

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
<title>Dashboard | Library MS</title>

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

/* Main Content */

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

/* Dashboard Cards */

.dashboard-container {
    max-width: 950px;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.dashboard-card {
    min-height: 145px;
    padding: 22px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.3s ease;
    cursor: pointer;
}

.dashboard-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.12);
}

.card-info p {
    font-size: 16px;
    margin-bottom: 12px;
}

.card-info h2 {
    font-size: 30px;
    font-weight: bold;
}

.card-icon {
    font-size: 38px;
}

/* Different Card Colours */

.books {
    background: #e3efff;
    color: #2563a6;
}

.students {
    background: #dff5e8;
    color: #23834e;
}

.issued {
    background: #fff0df;
    color: #d97706;
}

.returned {
    background: #fff8cc;
    color: #b58b00;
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

    .dashboard-container {
        grid-template-columns: 1fr;
    }

    .brand {
        font-size: 18px;
    }
}

@media(max-width: 480px) {
    .page-heading h1 {
        font-size: 23px;
    }

    .dashboard-card {
        min-height: 125px;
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

    <a href="dashboard.php" class="active">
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
        <h1><i class="fa-solid fa-gauge-high"></i> Dashboard</h1>
        <p>Welcome to your Library Management System.</p>
    </div>

    <div class="dashboard-container">

        <div class="dashboard-card books">
            <div class="card-info">
                <p>Total Books</p>
                <h2><?php echo $totalBooks; ?></h2>
            </div>
            <div class="card-icon">
              <a href="manage_books.php" >  <i class="fa-solid fa-book-open"></i> </a>
            </div>
        </div>

        <div class="dashboard-card students">
            <div class="card-info">
                <p>Total Students</p>
                <h2><?php echo $totalStudents; ?></h2>
            </div>
            <div class="card-icon">
              <a href="manage_students.php" >  <i class="fa-solid fa-users"></i> </a>
            </div>
        </div>

        <div class="dashboard-card issued" >
            <div class="card-info" >
                <p>Issued Books</p>
                <h2><?php echo $totalIssued; ?></h2>
            </div>
            <div class="card-icon">
              <a href="issue_book.php" > <i class="fa-solid fa-book-bookmark"></i></a>
            </div>
        </div>

        <div class="dashboard-card returned">
            <div class="card-info">
                <p>Returned Books</p>
                <h2><?php echo $totalReturned; ?></h2>
            </div>
            <div class="card-icon">
               <a href="return_book.php" > <i class="fa-solid fa-book-circle-check"></i></a>
            </div>
        </div>

    </div>

</div>

</body>
</html>
