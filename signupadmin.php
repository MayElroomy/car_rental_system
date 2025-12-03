<?php include('registeradmin.php') ?>

<html>
<head>
<link rel="stylesheet" media="screen" href="bootstrap.min.css">

<script type = "text/javascript">
   function do_signup()
   {
      var fname=document.forms["form2"]["fn"].value;
      var lname=document.forms["form2"]["ln"].value;
      var email = document.forms["form2"]["email"].value;
      var pass = document.forms["form2"]["pwd"].value;
      var pass = document.forms["form2"]["cpwd"].value;
      if(reg()&& validateEmail())

      {
         
         $.ajax
            ({
            type:'post',
            url:'index.php',
            data:{
               do_signup:"do_signup",
               email:email,
               password:pass,
            },
            success:function(response) 
            {
               if(response=="success")
               {
                  window.location.href="submit.php";
               }
               else
               {
                     
                     alert("Wrong Details");
               }
            }
         });
      } 
         return false;
   }


   function reg()
   {
      var empt1 = document.forms["form2"]["fn"].value;
      var empt2 = document.forms["form2"]["ln"].value;
      var empt3 = document.forms["form2"]["email"].value;
      var empt4 = document.forms["form2"]["pwd"].value;
      var empt5 = document.forms["form2"]["cpwd"].value;

      if (empt1.trim() == "" || empt2.trim()=="" || empt3.trim()=="" || empt4.trim()=="" || empt5.trim()=="")
      {
         alert("Please fill the empty field");
         return false;
      }
      else if(empt4 !=empt5)
      {
         alert("password & confirm password didn't match, please try again");
         return false;
      }
      else 
      {
         return true; 
      }
   } 




   function validateEmail(){      
   email =document.forms["form2"]["email"].value
   var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
   if( emailPattern.test(email))
   {
      return true;
   }
   else
   {
      alert("You have entered an invalid email address!");
      return false;
   }
 } 
   </script>
</head>
<body class="modal-body">
<style>
body {
  background-image: url('index.png');
  background-repeat: no-repeat;
  background-attachment:fixed;
  background-size:cover;
  overflow-x: hidden;
}
</style>

 <main  class="container" style="margin-top: 2%;margin-left:30%"> 
   <h1 style="color:black; margin-left:70%">Sign up<h1>
<form action='#' method='post' onsubmit="return do_signup();" id="form2">
<div class="form-group">
<label style="width:20%;font-size:20;color:black;margin-left:60%" class="form-control-plaintext" >First name:</label>
<input style="width:25%;font-size:20;color:black;margin-left:60%"type='text' class="form-control" name='fn'/>
<label style="width:20%;font-size:20;color:black;margin-left:60%" class="form-control-plaintext" >Last name:</label>
<input style="width:25%;font-size:20;color:black;margin-left:60%"type='text' class="form-control" name='ln'/>
<label style="width:20%;font-size:20;color:black;margin-left:60%"class="form-control-plaintext" >Email:</label>
<input style="width:25%;font-size:20;color:black;margin-left:60%"type='text' class="form-control" name='email'/>
<label style="width:20%;font-size:20;color:black;margin-left:60%" class="form-control-plaintext" >Password:</label>
<input style="width:25%;font-size:20;color:black;margin-left:60%"type='password' class="form-control" name='pwd'/>
<label style="width:20%;font-size:20;color:black;margin-left:60%" class="form-control-plaintext" >Confirm Password:</label>
<input style="width:25%;font-size:20;;margin-left:60%"type='password' class="form-control" name='cpwd'/>

</div>

<div style="margin-left:60%">
<input style="color:white;background-color:black;border: none;font-size:20;margin-left:30%" type='submit' name='reg_user' class="btn btn-success" value='Sign Up'/>
</div>
</form>
<a href="index.php" style="margin-left:60%; color:black ; font-size: 22px; font-weight: bold; margin-left:70%">Already have an account ?</a>

<!-- </main> -->
</body>
</html>

