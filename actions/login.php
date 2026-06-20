<?php
    include "../classes/User.php";

    $user = new User;
    $user->login($_POST); # username: john, password: john12345
    // $_POST holds all the data from the form in views/index.php

?>
