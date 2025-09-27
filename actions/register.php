<?php
include "../classes/User.php";

// Create an obj
$user = new User;

// call the method(inside the User.php in classes)
$user->store($_POST);

// $_POST['first_name'];
// $_POST['last_name'];
// $_POST['username'];
// $_POST['password'];
?>