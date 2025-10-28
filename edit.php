<?php

// include autoload file here..

include_once 'autoload.php';

if ( isset( $_POST[ 'update' ] ) ) {
    $id = $_POST[ 'id' ];
    $name = $_POST[ 'name' ];
    $email = $_POST[ 'email' ];
    $cell = $_POST[ 'cell' ];
    $uname = $_POST[ 'username' ];
    $old_image = $_POST[ 'image_old' ];
    $new_image = $_FILES[ 'image_new' ];
    if ( isset( $_POST[ 'gender' ] ) ) {
        $gender = $_POST[ 'gender' ];
    }
    $age = $_POST[ 'age' ];

    if ( isset( $_POST[ 'dept' ] ) ) {
        $dept = $_POST[ 'dept' ];
    }

    if ( empty( $new_image[ 'name' ] ) ) {
        $unique_name = $old_image;
    } else {
        $unique_name = move( image: $new_image );
        unlink( 'uploads/users/'. $old_image );
    }

    $updated_at = date('Y-m-d g:i:s');


    update( "Update users SET name='$name', email='$email', cell='$cell', username='$uname', gender='$gender', age='$age', department='$dept', image='$unique_name', updated_at='$updated_at' WHERE id = '$id'" );

    $msg = msg( 'Data Updated Success', 'success' );

}

if ( isset( $_GET[ 'edit_id' ] ) ) {
    $edit_id = $_GET[ 'edit_id' ];
    $data = find( 'users', $edit_id );
    $edit_student = $data->fetch_object();
}

?>

<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <title>Development Area</title>
    <!-- ALL CSS FILES  -->
    <link rel='stylesheet' href='assets/css/bootstrap.min.css'>
    <link rel='stylesheet' href='assets/css/style.css'>
    <link rel='stylesheet' href='assets/css/responsive.css'>
</head>

<body>

    <div class='container'>

        <a class='btn btn-primary btn-sm my-3' href='index.php'>Back</a>
        <br>

        <?php
            if ( isset( $msg ) ) {
                echo $msg;
            }

        ?>
        <br>

        <div class='card shadow'>
            <div class='card-body'>

                <h2>Edit
                    <?php echo $edit_student->name?> data
                </h2>
                <form action='' method='POST' enctype='multipart/form-data'>
                    <div class='form-group'>
                        <label for=''>Name</label>
                        <input name='name' class='form-control' value="<?php echo $edit_student->name?>" type='text'>
                    </div>
                    <div class='form-group'>
                        <label for=''>Email</label>
                        <input name='email' value="<?php echo $edit_student->email?>" class='form-control' type='text'>
                        <input type='hidden' value="<?php echo $edit_student->id?>" name='id'>
                    </div>
                    <div class='form-group'>
                        <label for=''>Cell</label>
                        <input name='cell' value="<?php echo $edit_student->cell?>" class='form-control' type='text'>
                    </div>
                    <div class='form-group'>
                        <label for=''>Username</label>
                        <input name='username' value="<?php echo $edit_student->username?>" class='form-control'
                            type='text'>
                    </div>
                    <div class='form-group'>
                        <label for=''>Age</label>
                        <input name='age' class='form-control' value="<?php echo $edit_student->age?>" type='text'>
                    </div>

                    <div class='form-group'>
                        <label for=''>Gender</label><br>
                        <label for=''>
                            <input name='gender' <?php echo ( $edit_student->gender == 'male' ) ?
                            'checked': '';
                            ?> value = 'male' type = 'radio'> Male
                        </label>
                        <label for=''>
                            <input name='gender' <?php echo ( $edit_student->gender == 'female' ) ?
                            'checked': '';
                            ?> value = 'female' type = 'radio'> Female
                        </label>
                        <label for=''>
                            <input name='gender' <?php echo ( $edit_student->gender == 'others' ) ?
                            'checked': '';
                            ?> value = 'others' type = 'radio'> Others
                        </label>
                    </div>
                    <div class='form-group'>
                        <label for=''>Department</label>
                        <select class='form-control' name='dept' id=''>
                            <option selected disabled value=''>Choose a Department</option>
                            <option <?php echo ( $edit_student->department == 'CSE' ) ?
                                'selected': '';
                                ?> value = 'CSE'>CSE</option>
                            <option <?php echo ( $edit_student->department == 'EEE' ) ?
                                'selected': '';
                                ?> value = 'EEE'>EEE</option>
                            <option <?php echo ( $edit_student->department == 'Accounting' ) ?
                                'selected': '';

                                ?> value = 'Accounting'>Accounting</option>
                            <option <?php echo ( $edit_student->department == 'Law' ) ?
                                'selected': '';
                                ?> value = 'Law'>Law</option>
                            <option <?php echo ( $edit_student->department == 'IT' ) ?
                                'selected': '';
                                ?> value = 'IT'>IT</option>
                        </select>
                    </div>

                    <div class='form-group'>
                        <label for=''>Choose an Image</label><br>

                        <img style='width: 200px;' id='preview_photo'
                            src='uploads/users/<?php echo $edit_student->image?>' alt=''><br>
                        <label for='profile_photo_new'><img src='./assets/media/img/17840-200.png' alt=''></label>
                        <input id='' name='image_old' class='form-control' type='hidden'
                            value="<?php echo $edit_student->image?>">
                        <input id='profile_photo_new' style='display: none;' name='image_new' class='form-control'
                            type='file'>
                    </div>

                    <div class='form-group'>
                        <input name='update' class='btn btn-primary' type='submit' value='Update Your data'>
                    </div>
                </form>

            </div>
        </div>

    </div>

    <!-- JS FILES  -->
    <script src='assets/js/jquery-3.4.1.min.js'></script>
    <script src='assets/js/popper.min.js'></script>
    <script src='assets/js/bootstrap.min.js'></script>
    <script src='assets/js/custom.js'></script>
</body>

</html>