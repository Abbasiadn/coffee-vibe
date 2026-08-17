<?php
require_once("connection.php");
//var_dump($conn);
if(isset($_POST["login"]) && $_POST["login"]=="login"){
  $query ="SELECT * FROM user WHERE email='".$_POST['email']."' AND password ='".$_POST['password']."' ";
  $result =mysqli_query($conn,$query);
  //var_dump($result);
  if($result->num_rows){
      $row =mysqli_fetch_assoc($result);
      $name =$row['first_name'];
      $id=$row['user-id'];
    //echo $id; 
      header("location:dash.php?msg=$name&id=$id");
  }else{
    header("location: index.php?msg=invalid Email or password.... try again!");
  } 
    
}
else if(isset($_POST["register"]) && $_POST["register"]=="register"){
    extract($_POST);
    $query ="INSERT INTO `user`( first_name, last_name, email, PASSWORD, phone_number, city) VALUES ('$first_name','$last_name','$email','$password','$phoneno','$city');";

    $result =mysqli_query($conn,$query);
    //var_dump($result);
    if($result){
        header("location: index.php?msg=Registered  .... log In Now !&status=1");
    }else{
      header("location: index.php?msg=Not Registered  .... try again!");
      
    }
}
else if(isset($_POST["logout"]) && $_POST["logout"]=="logout"){
    header("location: index.php");


}

?>


