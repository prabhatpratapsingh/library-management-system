<?php 
require_once("connection.php");
if (isset($_POST['action'])) {
  $action = $_POST['action'];
  if ($action == "fetch") {
    $wherecondition = "";
    if (isset($_POST['searchvalue'])) {

      $searchvalue = $_POST['searchvalue'];
      $wherecondition = "WHERE `sname` LIKE '%$searchvalue%' OR `email` LIKE '%$searchvalue%'";
    }
    $query = "SELECT * FROM `students` " . $wherecondition;
    $resp = mysqli_query($connection, $query);
    $row = mysqli_fetch_all($resp);
    // echo "<pre>";
    // print_r($row);
    // die();
    echo json_encode($row);
  }
   if ($action == "delete") {
    $id = $_POST['id'];
    if ($id) {

      $query = "DELETE FROM `students` WHERE `id` = '$id'";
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
    $query = "SELECT * FROM `students` WHERE `id`='$id'";
    $resp = mysqli_query($connection, $query);
    $row = mysqli_fetch_all($resp);
    echo json_encode($row);
  }

   if($action=="edit"){
  $studentData = $_POST['studentData'];

    $id = $studentData[0];
    $sname = $studentData[1];
    $email = $studentData[2];
    $department = $studentData[3];
    $mobile = $studentData[4];
    $password = $studentData[5];
  if($id){
    $query= "UPDATE `students` SET `id`='$id',`sname`='$sname',
    `email`='$email',`department`='$department',`mobile`='$mobile',`password`='$password' WHERE `id`=$id";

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

?>