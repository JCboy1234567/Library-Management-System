<?php
   session_start();

    $username = $_POST['username'];
    $password = $_POST['password'];

    $adminuser = "admin";
    $adminpass = "adminstatus123";


    if($username == $adminuser && $password == $adminpass){
        
       $_SESSION['admin'] = $username;
        header("Location: index.php");
       
        exit();
    }
    else{
        echo "Your Password or Username is Incorrect!";
    }

    

?>