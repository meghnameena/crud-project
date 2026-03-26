<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(135deg,#2c3e50,#4ca1af);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.home-card{
    width:400px;
    padding:30px;
    background:white;
    border-radius:10px;
    text-align:center;
    box-shadow: 10px 10px 5px black;
}

</style>
</head>
<body>
<div class="home-card">
<h3>User Management System</h3>
<hr>
<a href="<?php echo base_url('user/user/login'); ?>" class="btn btn-primary w-100 mb-3">
User Login
</a>
<a href="<?php echo base_url('admin/admin/login'); ?>" class="btn btn-dark w-100">
Admin Login
</a>
</div>
</body>
</html>