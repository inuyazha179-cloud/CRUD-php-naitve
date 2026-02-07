<?php

include('conn.php');

$id = $_POST['id'];

$query = mysqli_query($conn, "DELETE FROM users WHERE id=$id" );

header('location: read.php');
?>