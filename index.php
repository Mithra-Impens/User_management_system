<?php

require_once "utils/User.php";
require_once "utils/Validator.php";
require_once "data/users.php";

include_once "utils/helpers.php";


/*
Namespace Import
Using aliasing to avoid name conflicts
*/

use Utils\User;
use Utils\Validator as UserValidator;

/* users array gets fetched here */
$users = require "data/users.php";

/* Validator object is created */
$validator = new UserValidator();

showTitle("User Management System");

foreach($users as $userData)
{
    // Constructor used here
    $user = new User(
        $userData["username"],
        $userData["email"],
        $userData["password"]
    );

    echo $user->getProfile() . "<br>";

    echo "Username : " . $validator->validateUsername($user->username) . "<br>";

    echo "Email : " . $validator->validateEmail($user->email) . "<br>";

    echo "Password : " . $validator->validatePassword($user->password) . "<br>";

    printSeparator();
}