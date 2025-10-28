<?php

function create( $sql ) {
    return connection()->query( $sql );
}

function show( $table, $order = 'DESC' ) {

    return connection()->query( "SELECT * FROM $table ORDER by id $order" );

}

function find( $table, $id ) {
    return connection()->query( "SELECT * FROM $table WHERE id ='$id'" );
}

function update( $sql ) {
    connection()->query( $sql );
}

function delete( $table, $id ) {
    connection()->query( "DELETE FROM $table WHERE id ='$id'" );
    header( header: 'location: index.php' );
    return msg( 'data Deleted Success' );
}

function move( $image ) {
    $image_name = $image[ 'name' ];
    $image_name_tmp = $image[ 'tmp_name' ];

    $image_name_arr = explode( '.', $image_name );
    $image_ext = end( $image_name_arr );
    $unique_name = md5( time(). rand() ) . '.' . $image_ext;

    move_uploaded_file( $image_name_tmp, 'uploads/users/' . $unique_name );

    return $unique_name;

}

function msg( $text, $type = 'danger' ) {
    return $msg = "<p class='alert alert-$type'>$text<button class='close' data-dismiss='alert'>&times;</button></p>";

}

