<?php require_once("connection.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css	" href="bootstrap/dist/css/bootstrap.min.css">
    <title>MY Website  </title>
    <style>
      .one:hover{
       border-bottom:2px solid red ;
       transition: 0.2s; 
      }
    </style>
</head>
<body>
    <!---  Nav Bar  --->
    <div class="container-fluid  ">
        <div class="row ">
            <div class="col-sm-12 px-0 ">
         <nav class="navbar navbar-expand-lg " style="background-color:#6C3428">
  <div class="container-fluid ">
    <a class="navbar-brand text-light fs-4" href="#">Coffee  <sup class="text-warning"> Vibe</sup></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active text-light" aria-current="page" href="dash.php">Home</a>
        </li>
        <!-- <li class="nav-item">
          <a class="nav-link text-light" href="#">Link</a>
        </li>
        <li class="nav-item ">
          <a class="nav-link disabled text-light">Disabled</a>
        </li> -->
      </ul>
      <div class="">
         <form action="process.php" method="post">
         <button type="submit" value="logout" name="logout" class="btn btn-danger text-light " data-bs-toggle="modal" data-bs-target="#login"> Log out </button>
         </form>
    </div>
    </div>
    
  </div>
</nav>
 </div>
 </div>
 </div>
 
  <!---  Nav Bar  --->

  <div class="container shadow-lg mt-5 p-5">
    <div class="row mt-5">
        <div class="col-sm-12">
             <h1> Welcome <?= $_GET['msg']??"";?> </h1>

        </div>
        <div class="row">
        <div class="col-sm-12">
             <h1 class="text-center border-bottom border-3 border-primary pb-4 ">Order details  </h1>

        </div>
        <div class="row">
        <div class="col-sm-12">
             <?php 
             $query="SELECT product.`product_name`,product.`product_id`, product.`image_path`,order_product.`order_date`,order_product.`order_status` FROM order_product  JOIN product ON order_product.`product_id`=product.`product_id` JOIN USER ON order_product.`user_id`=user.`user-id` WHERE user.`user-id`='".$_GET['id']."';";
             $result=mysqli_query($conn,$query);
             if($result->num_rows){
               ?>
               <table class="table table-hover">
               <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Image </th>
                    <th scope="col">Product Title</th>
                    <th scope="col">Order Date</th>
                    <th scope="col">Order Status</th>
                </tr>
            </thead>
            <tbody>
             <?php
             while($row=mysqli_fetch_assoc($result)){

                ?> 
               
            <tr>
                <th scope="row"><?= $row['product_id']?></th>
                <td> <img src="<?= $row['image_path']?>.jpg" alt=""class="w-50" height="100px" style="border:4px solid #6C3428"  ></td>
                <td > <b><?= $row['product_name']?></b></td>
                <td><?= $row['order_date']?></td>
                <td ><p style="color:<?php echo ($row['order_status'])?"green":"red";?>; font-weight:bold" > <?= ($row['order_status']) ? "completed":"In-process"?></p></td>
                </tr>
            

                <?php
             }
             }
             ?>
          </tbody>
               </table>

        </div>
        
     
    </div>

     
    </div>
  </div>
  </div> 



   <!------ Add order------->
   <div class="container shadow-lg mt-5 p-5">
        <div class="row">
        <div class="col-sm-12">
             <h1 class="text-center border-bottom border-3 border-primary pb-4 "> Add Order   </h1>

        </div>
        <div class="row">
            
        <div class="col-sm-12">
            <center>
        <form class="w-25  d-grid border-1 border border px-5 py-5 shadow-lg " method="POST"  >
  <div class="mb-3">
  <select class="form-select " name="product" aria-label="Default select example">
      
            <option selected  >Open this select menu</option>
            <?php 
             $query= "SELECT * FROM product;";
             $result=mysqli_query($conn,$query);
             if($result->num_rows){
                while($product=mysqli_fetch_assoc($result)){
                ?>

            <option value="<?= $product['product_id']?>">&nbsp;&nbsp;  <?=$product['product_name']  ?> </option>
               <?php

                }    
             }
            ?>
            
         </select>

  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label"></label>
    <input type="date" class="form-control" name="orderdate" id="exampleInputEmail1" aria-describedby="emailHelp">
    
  </div>
  
  <button type="submit" value="order" name="order" class="btn btn-primary">Order NOW</button>
</form>
           
           
           
           
           <?php 
           if(isset($_POST['order'])){
            extract($_POST);
            //print_r($_POST);
             $query="INSERT INTO `order_product`(`user_id`, `product_id`, `order_date`) VALUES ('".$_GET['id']."','$product','$orderdate');";
             $result=mysqli_query($conn,$query);
             if($result){
                 echo "inserted "; 
             }else{
                echo "Not inserted";
             }
           }
             //$query="SELECT product.`product_name`,product.`product_id`, product.`image_path`,order_product.`order_date`,order_product.`order_status` FROM order_product  JOIN product ON order_product.`product_id`=product.`product_id` JOIN USER ON order_product.`user_id`=user.`user-id` WHERE user.`user-id`='".$_GET['id']."';";
             //$result=mysqli_query($conn,$query);
             //if($result->num_rows){
               ?>
               
             <?php
             //while($row=mysqli_fetch_assoc($result)){

                ?> 
               
                <?php
             //}
            // }
             ?>
            </center>
        </div>
        
    </div>


    </div>
  </div>
  </div> 





<div class="container-fluid ">
  <div class="row">
    <div class="col-sm-12 px-0 mt-5">
    <section class="">
  <!-- Footer -->
  <footer class="text-center text-white" style="background-color: #BA704F;">
    <!-- Grid container -->
    <div class="container p-4 pb-0">
      <section class="">
        <p class="d-flex justify-content-center align-items-center">
          <span class="me-3"> </span>
          <button data-mdb-ripple-init type="button" class="btn btn-outline-light btn-rounded">
        Log Out!
          </button>
        </p>
      </section>
    
    </div>
    <!-- Grid container -->
    <div class="text-center p-3" style="background-color:#561C24">
      © 2024 Copyright:
      <a class="text-white" href="index.php">Adnan Abbasi</a>
    </div>
    <!-- Copyright -->
  </footer>
  <!-- Footer -->
</section>
    </div>
  </div>
</div>




<script type="text/javascript" src="bootstrap/dist/js/bootstrap.bundle.min.js"></script>
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>