<?php
 require_once("connection.php");

 if(isset($_POST["submit"])){
    $student_id= $_POST["student_id"];
    $Book_name= $_POST["Book_name"];
    $student_name= $_POST["student_name"];
    $issue_date= $_POST["issue_date"];
    $due_date= $_POST["due_date"];
    $return_date= $_POST["return_date"];

 $query= "INSERT INTO `returned_books`( `student_id`, `book_name`,  `student_name`, `issue_date`, `due_date`, `return_date`) 
            VALUES ('$student_id','$Book_name','$student_name','$issue_date','$due_date','$return_date')";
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
    title: "Book returned successfully",
    showConfirmButton: true,
    confirmButtonText: "OK"
}).then(() => {
    window.location.href = "return_book_status.php";
    
});
</script>

</body>
</html>
       <?php
   }
 }
 
?>