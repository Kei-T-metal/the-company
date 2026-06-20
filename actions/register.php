<?php
    include "../classes/User.php";

    $user = new User;
    $user->store($_POST);
    // $_POST holds all the data from the form in views/register.php

?>
