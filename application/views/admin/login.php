<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body{
            background: linear-gradient(135deg,#1e3c72,#2a5298);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .loginbox{
            width:400px;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        </style>
</head>
<body>
<div class="loginbox">
<h3 class="text-center mb-4">Admin Login</h3>

<form action="" method="post">

<div class="mb-3">
<input type="text" name="username" class="form-control" placeholder="Enter Username">
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Enter Password">
</div>

<button type="submit" class="btn btn-primary w-100">Login</button>

</form>
<div class="text-center mt-3">
<a href="<?php echo base_url(); ?>">Back to Home page</a>
</div>
</div>
</body>
</html>