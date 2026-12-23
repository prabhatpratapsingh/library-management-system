<?php
require_once("connection.php");
if(isset($_POST["submit"])){
    $name= $_POST["name"];
    $genre= $_POST["genre"];
    $author= $_POST["author"];
    $publisher= $_POST["publisher"];
    $quantity= $_POST["quantity"];

   $query= "INSERT INTO books (bname,genre,author,publisher,quantity) VALUES
    ('$name','$genre','$author','$publisher','$quantity')";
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
    title: "Book added successfully",
    showConfirmButton: true,
    confirmButtonText: "OK"
}).then(() => {
    window.location.href = "manage_books.php";
});
</script>

</body>
</html>
       <?php
   }
}
?>