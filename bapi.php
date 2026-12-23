<?php
require_once("connection.php");
if (isset($_POST['action'])) {
  $action = $_POST['action'];
  if ($action == "FETCH") {
    $wherecondition = "";
    if (isset($_POST['searchvalue'])) {

      $searchvalue = $_POST['searchvalue'];
      $wherecondition = "WHERE `bname` LIKE '%$searchvalue%' OR `genre` LIKE '%$searchvalue%'";
    }
    $query = "SELECT * FROM `books` " . $wherecondition;
    $resp = mysqli_query($connection, $query);
    $row = mysqli_fetch_all($resp);
    // echo "<pre>";
    // print_r($row);
    // die();
    echo json_encode($row);
  }
  if ($action == "DELETE") {
    $id = $_POST['id'];
    if ($id) {

      $query = "DELETE FROM `books` WHERE `id` = '$id'";
      $resp = mysqli_query($connection, $query);
    }
    if ($resp) {
      $res = [
        "status" => 1,
        "action" => $action
      ];
    } else {
      $res = [
        "status" => 0,
        "action" => $action
      ];
    }
    echo json_encode($res);
  }


  if ($action == "Edit") {
    $id = $_POST['id'];
    $query = "SELECT * FROM `books` WHERE `id`='$id'";
    $resp = mysqli_query($connection, $query);
    $row = mysqli_fetch_all($resp);
    echo json_encode($row);
  }

   if($action=="edit"){
  $bookData = $_POST['bookData'];

    $id = $bookData[0];
    $bname = $bookData[1];
    $genre = $bookData[2];
    $author = $bookData[3];
    $publisher = $bookData[4];
    $quantity = $bookData[5];
  if($id){
    $query= "UPDATE `books` SET `id`='$id',`bname`='$bname',
    `genre`='$genre',`author`='$author',`publisher`='$publisher',`quantity`='$quantity' WHERE `id`=$id";

    $resp=mysqli_query($connection,$query);
  }
  if($resp){
    $res = [
                  "status" => 1,
                  "action" => $action
              ];
          } else {
              $res = [
                  "status" => 0,
                  "action" => $action
              ];
          }
          echo json_encode($res);

  }

 
  
}
