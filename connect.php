<?php
    $name=$_POST["name"];
    $email=$_POST["email"];
    $password=$_POST["pass"];
    $gender=$_POST["gender"];
    $dept=$_POST["dept"];
    $dob=$_POST["dob"];
    $age=$_POST["age"];

    $conn = mysql_connect("localhost","root","");
    mysql_select_db("doomsday");
    mysql_query("insert into register (Name,Email,Password,Gender,Department,DOB,Age) values ('$name','$email','$password','$gender','$dept','$dob','$age')");
    include("Register.php");
    mysql_close($conn);
?>