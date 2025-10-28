<?php

// include autoload file here..

include_once 'autoload.php';

if(isset($_GET['view_id'])){
    $id = $_GET['view_id'];
    $data = find('users', $id);
    $student = $data->fetch_object();
}


?>

<!DOCTYPE html>
<html lang = 'en'>

<head>
<meta charset = 'UTF-8'>
<title>Student personal profile</title>
<!-- ALL CSS FILES  -->
<link rel = 'stylesheet' href = 'assets/css/bootstrap.min.css'>
<link rel = 'stylesheet' href = 'assets/css/style.css'>
<link rel = 'stylesheet' href = 'assets/css/responsive.css'>
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-lg-6 mx-auto mt-5">
                <a class="btn btn-primary btn-sm my-3" href="index.php">Back</a>
                <div class="card">
                    <img class="card-img" style="width: 300px;" src="uploads/users/<?php echo $student->image?>" alt="">
                    <h2><?php echo $student->name?></h2>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <td>email:</td>
                                <td><?php echo $student->email?></td>
                            </tr>
                             <tr>
                                <td>cell:</td>
                                <td><?php echo $student->cell?></td>
                            </tr>
                            <tr>
                                <td>username:</td>
                                <td><?php echo $student->username?></td>
                            </tr>
                            <tr>
                                <td>age:</td>
                                <td><?php echo $student->age?></td>
                            </tr>
                            <tr>
                                <td>gender:</td>
                                <td><?php echo $student->gender?></td>
                            </tr>
                            <tr>
                                <td>dept:</td>
                                <td><?php echo $student->department?></td>
                            </tr>
                            
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- JS FILES  -->
    <script src = 'assets/js/jquery-3.4.1.min.js'></script>
    <script src = 'assets/js/popper.min.js'></script>
    <script src = 'assets/js/bootstrap.min.js'></script>
    <script src = 'assets/js/custom.js'></script>
    </body>

    </html>