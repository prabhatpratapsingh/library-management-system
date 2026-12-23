<?php require_once "connection.php";

 ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library Management System</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    min-height: 100vh;
    background: #f1f5f9;
    padding: 30px 20px;
}

/* Header */

header {
    text-align: center;
    margin-bottom: 30px;
}

.logo {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 55px;
    height: 55px;
    background: #183b56;
    color: white;
    border-radius: 15px;
    font-size: 27px;
    margin-bottom: 12px;
}

header h1 {
    color: #183b56;
    font-size: 28px;
    letter-spacing: 0.5px;
}

header p {
    color: #82909e;
    font-size: 14px;
    margin-top: 7px;
}

/* Registration Card */

.container {
    width: 100%;
    max-width: 470px;
    margin: auto;
    background: white;
    padding: 35px;
    border-radius: 18px;
    border: 1px solid #e7edf2;
    box-shadow: 0 12px 35px rgba(24, 59, 86, 0.08);
}

.form-heading {
    margin-bottom: 25px;
}

.form-heading h2 {
    color: #183b56;
    font-size: 24px;
    margin-bottom: 7px;
}

.form-heading p {
    color: #929eaa;
    font-size: 13px;
}



.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    color: #34495e;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

input {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #dce4eb;
    border-radius: 9px;
    background: #f9fbfd;
    font-size: 14px;
    color: #183b56;
    outline: none;
    transition: 0.3s;
}

input:focus {
    border-color: #269b91;
    background: white;
    box-shadow: 0 0 0 3px rgba(38, 155, 145, 0.10);
}

input::placeholder {
    color: #aab5bf;
}

/* Button */

button {
    width: 100%;
    padding: 14px;
    background: #183b56;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 8px;
    transition: 0.3s;
}

button:hover {
    background: #269b91;
    box-shadow: 0 6px 16px rgba(38, 155, 145, 0.2);
    transform: translateY(-2px);
}

/* Login Link */

.login {
    text-align: center;
    margin-top: 23px;
    color: #8995a1;
    font-size: 13px;
}

.login a {
    color: #269b91;
    text-decoration: none;
    font-weight: 600;
}

.login a:hover {
    text-decoration: underline;
}

/* Responsive */

@media(max-width: 500px) {
    body {
        padding: 25px 15px;
    }

    .container {
        padding: 27px 21px;
    }

    header h1 {
        font-size: 23px;
    }
}
.password-box {
    position: relative;
}

.password-box input {
    padding-right: 45px;
}

.eye-btn {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: auto;
    margin: 0;
    padding: 5px;
    background: transparent;
    color: #82909e;
    border: none;
    cursor: pointer;
    font-size: 17px;
}

.eye-btn:hover {
    background: transparent;
    color: #269b91;
    box-shadow: none;
    transform: translateY(-50%);
}
</style>
</head>

<body>

<header>
    <div class="logo">📚</div>
    <h1>Library Management System</h1>
    <p>Your gateway to knowledge and learning</p>
</header>

<div class="container">

    <div class="form-heading">
        <h2>Create Account</h2>
        <p>Register yourself to access the library.</p>
    </div>

    <form action="submit.php" method="POST">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email address" required>
        </div>
        <div class="form-group">
            <label>Department</label>
            <input type="text" name="department" placeholder="Enter your department" required>
        </div>

        <div class="form-group">
            <label>Mobile Number</label>
            <input type="tel" name="mobile" placeholder="Enter your mobile number" required>
        </div>

        <div class="form-group">
    <label>Password</label>
    <div class="password-box">
        <input type="password" id="password" name="password"
        placeholder="Create a password" required>
        <button type="button" class="eye-btn" onclick="togglePassword('password', this)">👁</button>
    </div>
</div>

<div class="form-group">
    <label>Confirm Password</label>
    <div class="password-box">
        <input type="password" id="confirm_password" name="confirm_password"
        placeholder="Confirm your password" required>
        <button type="button" class="eye-btn" onclick="togglePassword('confirm_password', this)">👁</button>
    </div>
</div>
        <button type="submit" name="submit">
            Create Account →
        </button>

    </form>

    <div class="login">
        Already registered? <a href="login.php">Login here</a>
    </div>

</div>

</body>
</html>
<script>
function togglePassword(id, button) {
    let password = document.getElementById(id);

    if (password.type === "password") {
        password.type = "text";
        button.innerHTML = "\uF340";
    } else {
        password.type = "password";
        button.innerHTML = "👁";
    }
}
</script>