<?php  
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   //save the user into the database
   $naam = $_POST['naam'];
   $email = $_POST['email'];
   $wachtwoord = $_POST['wachtwoord'];
   $conformWachtwoord = $_POST['conformWachtwoord'];
   $hashed_wachtwoord = password_hash($wachtwoord, PASSWORD_DEFAULT);
   $rol = "student";

    if ($wachtwoord === $conformWachtwoord) {
        $sql = "INSERT INTO gebruikers(naam,email,wachtwoord,rol) WHERE ($naam, $email,$hashed_wachtwoord, $rol )";
        
    } else {
        # code...
    }
    
} else {
    require 'views/registration.php';
}



?>