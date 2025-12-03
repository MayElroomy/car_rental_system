<?php include('login.php')?>

<html>
<head>
<link rel="stylesheet" media="screen" href="bootstrap.min.css">


<script type = "text/javascript">
   function do_login()
   {
      
      var email = document.forms["form1"]["email"].value;
      var pass = document.forms["form1"]["pwd"].value;
     
      if(required())
      {
         
         $.ajax
            ({
            type:'post',
            url:'index.php',
            data:{
               do_login:"do_login",
               email:email,
               password:pass
            },
            success:function(response) 
            {
               if(response=="success")
               {
                  window.location.href="login.php";
               }
               else
               {
                     
                     alert("Wrong Details");
               }
            }
         });
      }

      else
      {
         alert("Please Fill All The Details");
      }

      return false;
   }
   function required()
   {
      var empt1 = document.forms["form1"]["email"].value;
      var empt2 = document.forms["form1"]["pwd"].value;
      if (empt1.trim() == "" || empt2.trim()=="")
      {
         return false;
      }
      else 
      {
         return true; 
      }
   }


</script>
   
</head>
<body class="modal-body">
<style>
body {
  background-image: url('index.png');
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-size: cover;
  overflow-x: hidden;
  
}
</style>
<main  class="container" style="margin-top: 10%;margin-left:42%"> 
<h1 style="color:black; margin-left:45%; margin-top: 1%; font-size:60; font-style: italic;text-shadow: 2px 2px 5px black;font-family: 'Lobster Two', cursive">Log in<h1>
<form action='#' method='post' onsubmit="return do_login();" id="form1">
<div class="form-group">
<label style="color:black;font-size:20;margin-top: 3%;margin-left:40%" class="form-control-plaintext" >Email:</label>
<input style="width:30% ;margin-left:40%" type='text' class="form-control" name='email' id='email'/>
<label style="color:black;font-size:20;margin-left:40%; margin-top: 3.2%" class="form-control-plaintext" >Password:</label>
<input style="width:30% ;margin-left:40%" type='password' class="form-control" class="form-control"  name='pwd' id='password'/>

</div>
<div style="margin-left: 30%">
<input style="color:white;background-color:black;border: none;font-size:20;margin-left:30%;margin-top: 5%" type='submit' name='submit' class="btn btn-success" value='Log in'/>
</div>
</form>

<a href="signup.php"style=" color:black;margin-left:60% ;font-weight: bold; font-size: 20px;margin-top: 6% ">Create an account</a><br>
<a href="admin.php" style=" color:black ;margin-left:60% ;font-weight: bold; font-size: 20px;margin-top: 6.2%">Log in as admin</a>


</form>
</main>
</body>
</html>
