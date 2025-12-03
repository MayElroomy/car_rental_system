<?php
session_start();

$host="localhost";
$user="root";
$password="";
$db="carrentaldb";

$db_connect= mysqli_connect($host,$user,$password,$db);
$db_select = mysqli_select_db($db_connect,$db);

if(isset($_POST['reg_user'])){
    $fname = $_POST['fn'];
    $lname = $_POST['ln'];
    $email = $_POST['email'];
    $password_1 = $_POST['pwd'];
    $password_2 = $_POST['cpwd'];

    $sql = "SELECT * FROM admin WHERE email='$email'";
    $result = mysqli_query($db_connect,$sql);
        
    if(mysqli_num_rows($result) == 0)
    {
        $sql = "INSERT INTO admin (email,`password`,fname,lname)
        VALUES ('$email','$password_1','$fname','$lname')";
        $result = mysqli_query($db_connect,$sql);

        if($result)
        {
            echo"<script> alert('Registration Done Successfully')</script>";
            $query = "SELECT * FROM admin WHERE email = '$email'";
            $result = mysqli_query($db_connect, $query);
            $userRow = mysqli_fetch_array($result);
            $fname = $userRow['fname'];
            $lname = $userRow['lname'];
            $email = $userRow['email'];
            $_SESSION['email']=$email;
            $_SESSION['fname']=$fname;
            $_SESSION['lname']=$lname;
            $_SESSION['phone']=$phone;
            header('location:adminhome.php');

        }else {
            echo "<script>alert('Something went wrong')</script>";
             }
    }else {
        echo "<script>alert('Email Already Exists !!')</script>";
          }   
        }
    
?>