<?php 
require_once("connection.php");

if(isset($_POST["submit"])){
    $name= $_POST["name"];
    $email= $_POST["email"];
    $department= $_POST["department"];
    $mobile= $_POST["mobile"];
    $password= $_POST["password"];

   $query= "INSERT INTO `students`(`sname`, `email`, `department`, `mobile`, `password`)
    VALUES ('$name','$email','$department','$mobile','$password')";
   $result= mysqli_query($connection,$query); 
   if($result){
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
    icon: "success",
    title: "Student added successfully",
    showConfirmButton: true,
    confirmButtonText: "OK"
}).then(() => {
    window.location.href = "manage_students.php";
});
</script>

</body>
</html>
       <?php
   }
}

?>