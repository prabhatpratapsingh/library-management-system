<?php
require_once("connection.php");
if(isset($_POST["issue"])){
    $book_name= $_POST["Book_name"];
    $student_id= $_POST["student_id"];
    $student_name= $_POST["student_name"];
    $issue_date= $_POST["issue_date"];
    $due_date= $_POST["due_date"];

    $query= "INSERT INTO `issued_books`( `book_name`, `student_id`, `student_name`, `issue_date`, `due_date`, `return_date`, `status`) 
        VALUES ('$book_name','$student_id','$student_name','$issue_date','$due_date','[value-6]','[value-7]')";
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
    icon: "info",
    title: "Book issued successfully",
    showConfirmButton: true,
    confirmButtonText: "OK"
}).then(() => {
    window.location.href = "manage_issued_books.php";
   
});
</script>

</body>
</html>
       <?php
   }
}


?>