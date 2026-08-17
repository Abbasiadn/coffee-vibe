<?php require_once("connection.php");
   $query="SELECT * FROM products;";
   $result=mysqli_query($conn,$query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css	" href="bootstrap/dist/css/bootstrap.min.css">
    <title>MY Website </title>
    <style>
    .one:hover {
        border-bottom: 2px solid red;
        transition: 0.2s;
    }
    </style>
</head>

<body>
    <!---  Nav Bar  --->
    <div class="container-fluid  ">
        <div class="row  ">
            <div class="col-sm-12 px-0 ">
                <nav class="navbar navbar-expand-lg " style="background-color:#6C3428">
                    <div class="container-fluid ">
                        <a class="navbar-brand text-light fs-3 px-4" href="#">Coffee <sup class="text-warning">Vibe
                            </sup></a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                <li class="nav-item">
                                    <a class="nav-link active text-light" aria-current="page" href="index.php">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-light" href="#">Link</a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link disabled text-light">Disabled</a>
                                </li>
                            </ul>
                            <div class="">
                                <button type="button" class="btn btn-warning text-dark fw-bold" data-bs-toggle="modal"
                                    data-bs-target="#register"> Register </button>
                                <button type="button" class="btn btn-warning text-dark fw-bold" data-bs-toggle="modal"
                                    data-bs-target="#login"> Log IN </button>

                            </div>
                        </div>

                    </div>
                </nav>
            </div>
        </div>
    </div>

    <!---  Nav Bar  --->
    <!---  silder   --->
    <div class="container-fluid shadow-lg">
        <div class="row">
            <div class="col-sm-12 pb-2 px-0 ">
                <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="image/img1.jpg" class="d-block w-100" height="500" alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="image/img2.jpg" class="d-block w-100" height="500" alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="image/img3.png" class="d-block w-100" height="500" alt="...">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php if(isset($_GET['msg'])){
    ?>
    <div class="alert alert-<?= isset($_GET['status'])?"success":"warning"; ?>   w-100  mt-5 " role="alert">
        <strong> Alart </strong>
        <p> <?=$_GET['msg']??''?> </p>
    </div>
    <?php
}
 ?>
    <!---  silder   --->
    <div class="container  shadow-lg">
        <div class="row mt-5">
            <div class="col-sm-12 ">
                <h1 class="display-4 pb-3 text-center border-bottom border-3 border-primary text-uppercase fw-bold "
                    style="color:#BA704F"> Introduce </h1>
            </div>
        </div>
        <div class="row py-5">
            <div class="col-sm-12 mx-3 ">
                <div class="row">
                    <div class="col-sm-4 shadow-lg py-3  ">
                        <img src="image/img4.jpg" alt="" class="d-block w-100" height="250">
                    </div>
                    <div class="col-sm-8 ">
                        <div>
                            <div class="card-body card  px-4 shadow-lg col-sm-11 ">
                                <h1 class=" card-title fw-bold text-warning">Coffie </h1>
                                <p class="card-text lead">Welcome to Coffee <sup> " vibe "</sup> ! We love coffee, and
                                    we want to share that love with you. Our website is all about helping you enjoy
                                    great coffee at home. We've picked out some really tasty beans from different places
                                    around the world. And we've got easy guides to help you make delicious coffee
                                    yourself, whether you use a fancy machine or just a simple pot. Plus, we've got
                                    stories about the people who grow and roast the coffee. So, come join us, and let's
                                    explore the wonderful world of coffee together!" </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container  shadow-lg mt-5">
        <div class="row">
            <div class="col-sm-12 ">
                <h1 class="display-5  text-center text-uppercase fw-bold mt-5 one fw-bold" style="color:#BA704F">
                    Services </h1>
            </div>

        </div>
        <div class="row">
            <div class="col-sm-12 px-5 py-5">
                <div class="row">
                    <?php if($result->num_rows){
         while($row=mysqli_fetch_assoc($result)){
       ?>
                    <div class="col-sm-3 mx-2  p-3 border-1 border my-2  ">
                        <img src="<?= $row['image_path'] ?>.jpg" alt="" class="w-100" height="200px">
                        <p class="card-title text-center fw-bold  fs-4" style="color:#6C3428"><?=$row['product_name'] ?>
                        </p>
                        <p class="card-text text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet
                            optio nulla odit sunt distinctio atque aperiam et dignissimos? Illum voluptatem blanditiis
                            excepturi hic at minus aliquam dolorem ut ipsa est. </p>
                    </div>
                    <?php } } ?>
                    <!-- <div class="col-sm-2 mx-3 border-1 border  "> <p class="card-title text-center fw-bold  fs-4">Coffie</p>
            <p class="card-text text-muted ">Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet optio nulla odit sunt distinctio atque aperiam et dignissimos? Illum voluptatem blanditiis excepturi hic at minus aliquam dolorem ut ipsa est. </p></div>
      <div class="col-sm-2 mx-3 border-1 border  "> <p class="card-title text-center fw-bold  fs-4">Coffie</p>
            <p class="card-text text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet optio nulla odit sunt distinctio atque aperiam et dignissimos? Illum voluptatem blanditiis excepturi hic at minus aliquam dolorem ut ipsa est. </p></div>
      <div class="col-sm-2 mx-3  border-1 border "> <p class="card-title text-center fw-bold  fs-4">Coffie</p>
            <p class="card-text text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet optio nulla odit sunt distinctio atque aperiam et dignissimos? Illum voluptatem blanditiis excepturi hic at minus aliquam dolorem ut ipsa est. </p></div>
            <div class="col-sm-2 mx-3  border-1 border "> <p class="card-title text-center fw-bold  fs-4">Coffie</p>
            <p class="card-text text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet optio nulla odit sunt distinctio atque aperiam et dignissimos? Illum voluptatem blanditiis excepturi hic at minus aliquam dolorem ut ipsa est. </p></div>
    </div> -->
                </div>
            </div>
        </div>
    </div>

    <div class="container  shadow-lg mt-5">
        <div class="row">
            <div class="col-sm-12 ">
                <h1 class="display-5 text-center border-bottom border-3 border-primary text-uppercase fw-bold"
                    style="color:#6C3428"> Contact </h1>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-3 "> </div>
            <div class="col-sm-9 p-4 w-50 shadow-lg my-3">

                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Email </label>
                    <input type="email" class="form-control" id="exampleFormControlInput1"
                        placeholder="name@example.com">
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">write here</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                </div>
                <div class="mb-3 d-grid">
                    <button type="submit" class="btn btn-warning">SEND</button>
                </div>

            </div>

        </div>
    </div>

    </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="login" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Log IN Form</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <form action="process.php" method="post">
                            <label for="exampleFormControlInput1" class="form-label">Email </label>
                            <input type="email" class="form-control" name="email" id="exampleFormControlInput1"
                                placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput2" class="form-label ">Password</label>
                        <input type="password" class="form-control" name="password" id="exampleFormControlInput2"
                            placeholder="123a@A">
                    </div>
                    <div class="mb-3 d-grid px-2">
                        <button type="submit" value="login" name="login" class="btn btn-primary ">Log IN</button>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>



    <!-- Register  -->
    <div class="modal fade" id="register" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Register Form</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <form action="process.php" method="post">
                            <label for="exampleFormControlInput1" class="form-label">First Name </label>
                            <input type="text" name="first_name" class="form-control" id="exampleFormControlInput1"
                                placeholder="Ex: Ali ">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput2" class="form-label ">Last Name</label>
                        <input type="text" name="last_name" class="form-control" id="exampleFormControlInput2"
                            placeholder="Ex: khan">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput2" class="form-label ">Email</label>
                        <input type="email" name="email" class="form-control" id="exampleFormControlInput2"
                            placeholder="Ex: john_remay@gmail.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput2" class="form-label ">Password</label>
                        <input type="password" name="password" class="form-control" id="exampleFormControlInput2"
                            placeholder="123a@A">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput2" class="form-label ">Phone Number</label>
                        <input name="phoneno" type="text" class="form-control" id="exampleFormControlInput2"
                            placeholder="92-0300-00000">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput2" class="form-label ">City</label>
                        <input name="city" type="text" class="form-control" id="exampleFormControlInput2"
                            placeholder="Ex: Hyderabad">
                    </div>

                    <div class="mb-3 d-grid px-2">
                        <button type="submit" value="register" name="register"
                            class="btn btn-primary ">Register</button>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
    <div class="container-fluid  ">
        <div class="row">
            <div class="col-sm-12 px-0 mt-5">
                <section class="">
                    <!-- Footer -->
                    <footer class="text-center text-white" style="background-color: #BA704F;">
                        <!-- Grid container -->
                        <div class="container p-4 pb-0">
                            <section class="">
                                <p class="d-flex justify-content-center align-items-center">
                                    <span class="me-3">Register for free</span>
                                    <button data-mdb-ripple-init type="button"
                                        class="btn btn-outline-light btn-rounded">
                                        Sign up!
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html>