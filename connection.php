<?php
  $host ="localhost";
  $user_name ="root";
  $password_db ="";
  $DB_Name ="shop_db";
  $conn =mysqli_connect($host,$user_name,$password_db,$DB_Name);

  if(mysqli_connect_errno()){
   
    echo "Database Connection Error  ".mysqli_connect_error();

  }




?>