<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family: "Merriweather", serif;
background:#f4f6f9;
font-family: "PT Serif", serif;
font-size:15px;
}

.main{
display:flex;
}

.sidebar{
width:220px;
background:#1f2d3d;
height:100vh;
padding-top:20px;
color:white;
}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
font-size:16px;
}

.sidebar a:hover{
background:#007bff;
}


.content{
flex:1;
padding:40px;
}


.dashboard{
display:flex;
gap:25px;
margin-top:40px;
}

.card{
flex:1;
padding:25px;
border-radius:10px;
color:white;
box-shadow:2px 8px 20px rgba(22, 5, 5, 0.64);
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

.card h2{
font-size:30px;
margin-bottom:10px;
}


.blue{
background:#007bff;
}

.yellow{
background:#f4b400;
}

.green{
background:#28a745;
}

</style>

</head>

<body>

<div class="main">

<div class="sidebar">

<h2>Admin Panel</h2>

<a href="<?php echo base_url('admin/dashboard'); ?>">Dashboard</a>

<a href="<?php echo base_url('index.php/admin/admin/users'); ?>">Users</a>

<a href="<?php echo base_url('index.php/admin/admin/login'); ?>">Logout</a>

</div>

<div class="content">

<h2>Dashboard</h2>

<div class="dashboard">

<div class="card blue">
<h2><?php echo $total_users; ?></h2>
<p>Total Registered Users</p>
</div>

<div class="card yellow">
<h2><?php echo $users_10_days; ?></h2>
<p>Registered in last 10 days</p>
</div>

<div class="card green">
<h2><?php echo $users_30_days; ?></h2>
<p>Registered in last 30 days</p>
</div>

</div>

</div>

</div>

</body>
</html>