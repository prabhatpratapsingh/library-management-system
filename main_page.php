
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library Management System</title>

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

/* Main Area */

.main {
    margin-left: 260px;
    margin-top: 72px;
    min-height: calc(100vh - 72px);
    padding: 30px;
    background: #f4f5f9;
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
        padding: 20px;
    }

    .brand {
        font-size: 18px;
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

<!-- Empty Main Content -->

<div class="main">
</div>

</body>
</html>
