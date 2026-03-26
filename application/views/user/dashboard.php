<!DOCTYPE html>
<html>
<head>

<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- jQuery (required) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<style>

body{
background:#f4f6f9;
font-family: "Playfair Display", serif;
}

.sidebar{
height:100vh;
background:#20B2AA;
color:white;
padding:20px;
}

.sidebar a{
color:white;
display:block;
margin:15px 0;
text-decoration:none;
font-size:19px;
}

.sidebar a:hover{
color:grey;
}

.content{
padding:30px;}


#toast-container {
    position: fixed;
    top: 20px;
    right:20px;
    z-index: 999;
}

.toast {
    min-width: 250px;
    margin-bottom: 10px;
    padding: 12px 18px;
    border-radius: 6px;
    color: #fff;
    font-weight: 500;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateX(0);
    transition: all 0.4s ease;
}

.toast.show {
    opacity: 1;
    transform: translateX(-10px);
}

.toast.success {
    background-color: #28a745;
}

.toast.error {
    background-color: #dc3545;
}

</style>
</head>

<body>
<div class="container-fluid">
<div class="row">
<div class="col-md-2 sidebar">

<script>
setTimeout(function(){
    var msg = document.getElementById("flash-msg");
    if(msg){
        msg.style.display = "none";
    }
    },3000);
</script>

<h4>User Panel</h4>
<hr>

<a href="<?php echo base_url('dashboard'); ?>">Dashboard</a>
<a href="<?php echo base_url('profile'); ?>">My Profile</a>
<a href="<?php echo base_url('change_password'); ?>">Change Password</a>
<a href="<?php echo base_url('logout');?>">Logout</a>

</div>

<div class="col-md-10 content">

<?php if($this->session->flashdata('success')): ?>
<script>
    toastr.success("<?= $this->session->flashdata('success'); ?>");
</script>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
<script>
    toastr.error("<?= $this->session->flashdata('error'); ?>");
</script>
<?php endif; ?>

<script>
function showToast(message, type = 'success') {

    var container = document.getElementById("toast-container");

    var toast = document.createElement("div");
    toast.className = "toast " + type;
    toast.innerText = message;

    container.appendChild(toast);

    // show animation
    setTimeout(() => {
        toast.classList.add("show");
    }, 100);

    // auto remove
    setTimeout(() => {
        toast.classList.remove("show");

        setTimeout(() => {
            toast.remove();
        }, 400);

    }, 3000);
}
</script>
<!-- <div class="dashboard-banner"> -->
<h2>Welcome <?php echo $this->session->userdata('username');?></h2>
<hr>
<p>This is my dasboard</p>
</body>
</html>