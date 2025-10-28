<?php

// include autoload file here..

include_once 'autoload.php';

if ( isset( $_POST[ 'add' ] ) ) {
    $name = $_POST[ 'name' ];
    $email = $_POST[ 'email' ];
    $cell = $_POST[ 'cell' ];
    $uname = $_POST[ 'username' ];
    if ( isset( $_POST[ 'gender' ] ) ) {
        $gender = $_POST[ 'gender' ];
    }
    $age = $_POST[ 'age' ];
    // mail check
    $mail_check = connection()->query( "SELECT email FROM users WHERE email='$email'" );

    if ( isset( $_POST[ 'dept' ] ) ) {
        $dept = $_POST[ 'dept' ];
    }

    $uni_name = move( $_FILES[ 'image' ] );

    if ( empty( $name ) || empty( $email ) || empty( $cell ) ||  empty( $uname ) ||  empty( $gender ) || empty( $age ) ||  empty( $dept ) || empty( $uni_name ) ) {
        $msg = msg( text: 'All Fields Are Required' );

    } else if ( filter_var( $email, FILTER_VALIDATE_EMAIL ) == false ) {
        $msg = msg( 'Invalid Mail address' );
    } else if ( $mail_check->num_rows > 0 ) {
        $msg = msg( 'Email is already taken.', 'warning' );

    } else {
        create( "INSERT into users(name, email, cell, username, gender, age, department, image)VALUES('$name', '$email', '$cell', '$uname', '$gender', '$age', '$dept', '$uni_name')" );

        $msg = msg( 'Data Inserted Success', 'success' );
    }

}

if ( isset( $_GET[ 'delete_id' ] ) ) {
    $id = $_GET[ 'delete_id' ];
    $msg = delete( 'users', $id );
}
if ( isset( $_GET[ 'photo' ] ) ) {
    $photo_name = $_GET[ 'photo' ];
    unlink( 'uploads/users/' . $photo_name );
}

?>

<!DOCTYPE html>
<html lang = 'en'>

<head>
<meta charset = 'UTF-8'>
<title>Development Area</title>
<!-- ALL CSS FILES  -->
<link rel = 'stylesheet' href = 'assets/css/bootstrap.min.css'>
<link rel = 'stylesheet' href = 'assets/css/style.css'>
<link rel = 'stylesheet' href = 'assets/css/responsive.css'>
</head>

<body>

<div class = 'wrap-table'>
<a class = 'btn btn-primary mb-3' href = '#modal' data-toggle = 'modal'>Add New Student</a>

<br>

<?php
if ( isset( $msg ) ) {
    echo $msg;
}

?>
<br>

<div class = 'card shadow'>
<form action = '' method = 'POST'>
<div class = 'my-3 d-flex justify-content-center'>
<input name = 'search' type = 'text' class = 'form-control w-25' placeholder = 'Search here..'>

<div class = 'form-group'>
<select class = 'form-control' name = 'searchDept' id = ''>
<option selected disabled value = ''>Choose a Department</option>
<option value = 'CSE'>CSE</option>
<option value = 'EEE'>EEE</option>
<option value = 'Accounting'>Accounting</option>
<option value = 'Law'>Law</option>
<option value = 'IT'>IT</option>
</select>
</div>

<button name = 'searchBtn' type = 'submit' class = 'btn btn-primary'>Search</button>
</div>

</form>
<div class = 'card-body'>
<h2>All Data</h2>
<table class = 'table table-striped'>
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Email</th>
<th>cell</th>
<th>Username</th>
<th>Age</th>
<th>Gender</th>
<th>Department</th>
<th>Photo</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
// seach functionlity
if ( isset( $_POST[ 'searchBtn' ] ) ) {
    $name = $_POST[ 'search' ];
    $dept = $_POST[ 'searchDept' ];
    $data = connection()->query( "SELECT * FROM users WHERE name LIKE '%$name%' OR department LIKE '%$dept%'" );
} else {

    $data = connection()->query( 'SELECT *  FROM users' );
}

//

$i = 1;
while( $students = $data->fetch_object() ) {

    ?>

    <tr>
    <td><?php echo $i;

    $i++?></td>
    <td><?php echo $students->name ?></td>
    <td><?php echo $students->email ?></td>
    <td><?php echo $students->cell ?></td>
    <td><?php echo $students->username ?></td>
    <td><?php echo $students->age ?></td>
    <td><?php echo $students->gender ?></td>
    <td><?php echo $students->department ?></td>
    <td><img src = 'uploads/users/<?php echo $students->image?>' alt = ''></td>
    <td>
    <a class = 'btn btn-sm btn-info' href = 'profile.php?view_id=<?php echo $students->id ?>'>View</a>
    <a class = 'btn btn-sm btn-warning' href = 'edit.php?edit_id=<?php echo $students->id ?>'>Edit</a>
    <a id = 'delete_user' class = 'btn btn-sm btn-danger' href = '?delete_id=<?php echo $students->id ?>&photo=<?php echo $students->image ?>&name=<?php echo $students->name ?>'>Delete</a>
    </td>
    </tr>

    <?php }
    ?>

    </tbody>
    </table>
    </div>
    </div>
    </div>

    <!-- modal of create student -->

    <div id = 'modal' class = 'modal modal-fade'>
    <div class = 'modal-dialog modal-dialog-centered'>
    <div class = 'modal-content'>
    <!-- <div class = 'modal-header'>
    <h2>Add New Student Here.</h2>
    </div> -->
    <div class = 'modal-body'>

    <div class = 'wrap shadow'>
    <div class = 'card'>
    <div class = 'card-body'>
    <h2>Add New Student</h2>
    <form action = '' method = 'POST' enctype = 'multipart/form-data'>
    <div class = 'form-group'>
    <label for = ''>Name</label>
    <input name = 'name' value = "<?php if(isset($_POST['name'])){
        echo $_POST['name'];
    } ?>" class = 'form-control' type = 'text'>
    </div>
    <div class = 'form-group'>
    <label for = ''>Email</label>
    <input name = 'email' value = "<?php if(isset($_POST['email'])){
        echo $_POST['email'];
    } ?>" class = 'form-control' type = 'text'>
    </div>
    <div class = 'form-group'>
    <label for = ''>Cell</label>
    <input name = 'cell' class = 'form-control' type = 'text'>
    </div>
    <div class = 'form-group'>
    <label for = ''>Username</label>
    <input name = 'username' class = 'form-control' type = 'text'>
    </div>
    <div class = 'form-group'>
    <label for = ''>Age</label>
    <input name = 'age' class = 'form-control' type = 'text'>
    </div>

    <div class = 'form-group'>
    <label for = ''>Gender</label><br>
    <label for = ''>
    <input name = 'gender' value = 'male' type = 'radio'> Male
    </label>
    <label for = ''>
    <input name = 'gender' value = 'female' type = 'radio'> Female
    </label>
    <label for = ''>
    <input name = 'gender' value = 'others' type = 'radio'> Others
    </label>
    </div>
    <div class = 'form-group'>
    <label for = ''>Department</label>
    <select class = 'form-control' name = 'dept' id = ''>
    <option selected disabled value = ''>Choose a Department</option>
    <option value = 'CSE'>CSE</option>
    <option value = 'EEE'>EEE</option>
    <option value = 'Accounting'>Accounting</option>
    <option value = 'Law'>Law</option>
    <option value = 'IT'>IT</option>
    </select>
    </div>

    <div class = 'form-group'>
    <label for = ''>Choose an Image</label><br>
    <img style = 'width: 200px;' id = 'preview_photo' src = '' alt = ''><br>
    <label for = 'profile_photo'><img src = './assets/media/img/17840-200.png' alt = ''></label>
    <input id = 'profile_photo' style = 'display: none;' name = 'image' class = 'form-control' type = 'file'>
    </div>

    <div class = 'form-group'>
    <input name = 'add' class = 'btn btn-primary' type = 'submit' value = 'Sign Up'>
    </div>
    </form>
    </div>
    </div>
    </div>

    </div>
    <div class = 'modal-footer'>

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