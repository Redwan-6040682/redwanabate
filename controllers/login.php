<?php  
if ($_SERVER['REQUEST_METHOD']=== 'POST') {
    // echo 'The request method is POST so process the login';
    $email = $_POST['email'];
    $wachtwoord = $_POST['wachtwoord'];
    echo "You tried to login with email: ".$email." and password: ".$wachtwoord;
} else {
    require 'views/login.php';
}



?>