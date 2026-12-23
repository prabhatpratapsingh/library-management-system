<?php 

require_once "connection.php";


session_start();

session_unset();
    ?>
       <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
</head>

<body>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
Swal.fire({
    position: "center",
    icon: "error",
    title: "Logout successful",
    showConfirmButton: true,
    confirmButtonText: "OK"
}).then(() => {
    window.location.href = "main_page.php";
});
</script>

</body>
</html>
       <?php
 session_destroy();

?>






