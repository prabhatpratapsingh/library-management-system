<?php

$host = "localhost";
$db_user="root";
$db_pass="";
$db_name="lms_pro";

$connection = mysqli_connect($host,$db_user,$db_pass,$db_name);

if($connection){
    // echo "connection successfull";
    }else{
        echo"failed";
    }


?>