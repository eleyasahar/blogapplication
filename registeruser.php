<?php
include 'navbar.html';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>
</head>
<body>
  
  <form style="width: 600px;  margin-top:100px; margin-left: 400px;" action="register.php" method="post">
  <div class="form-group">
    <label for="exampleFormControlInput1">FullName</label>
    <input type="text" class="form-control-sm" id="exampleFormControlInput1" placeholder="enteryouname" name="fullname">
  </div>
  <div class="form-group">
    <label for="exampleFormControlSelect1">User name</label>
    <input type="text" class="form-control-sm" id="exampleFormControlSelect1" name="username" placeholder="username">
  </div>
  <div class="form-group">
    <label for="exampleFormControlSelect2">Department</label>
    <select multiple class="form-control-sm" id="exampleFormControlSelect2" name="Department">
      <option>Hr</option>
      <option>Doctor</option>
      <option>Medical</option>
      <option>It</option>
      <option>Pathology lab</option>
    </select>
  </div>
  <div class="form-group">
    <div class="form-group">
    <label for="exampleInputPassword1">Password</label>
    <input type="password" class="form-control-sm" id="exampleInputPassword1" name="password">
  </div>
    <button class="btn btn-primary" type="submit" name="submit">Submit form</button><br>
     <i>already have an account? <a href="loginuser.php">Login here</a></i>
  </div>

 
</form>


<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>