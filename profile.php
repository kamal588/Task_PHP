<?php

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    echo 'ERROR 404.';
}else{
    $userName=$_POST['name'];
    $password=$_POST['pass'];
    $email=$_POST['email'];
    
    echo "Your UserName is ($userName) ,<br>
     And your Password is ($password) ,<br>
      And your Email is ($email)";

}


?>