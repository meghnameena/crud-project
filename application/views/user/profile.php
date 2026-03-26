<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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
display:block;
color:white;
margin:15px 0;
text-decoration:none;
font-size:19px;
}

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
.content{
padding:30px;
}

</style>
</head>
<body>
<div class="container-fluid">

<div class="row">

<!-- Sidebar -->

<div class="col-md-2 sidebar">

<h4>User Panel</h4>
<hr>

<a href="<?php echo base_url('dashboard'); ?>">Dashboard</a>

<a href="<?php echo base_url('profile'); ?>">My Profile</a>

<a href="<?php echo base_url('change_password'); ?>">Change Password</a>

<a href="<?php echo base_url('logout'); ?>">Logout</a>

</div>


<!-- Content -->

<div class="col-md-10 content" >
<div id="toast-container"></div>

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

<h3>My Profile</h3>
<hr>

<form method="post" action="<?php echo base_url('index.php/user/user/update_profile'); ?>">
<input type="hidden" name="id" value="<?php echo $user->id; ?>">
<div class="row">

<div class="col-md-6 mb-3">
<label>First Name</label>
<input type="text" name="first_name" class="form-control" value="<?php echo $user->firstname; ?>">

</div>

<div class="col-md-6 mb-3">
<label>Last Name</label>
<input type="text" name="last_name" class="form-control" value="<?php echo $user->lastname; ?>">
</div>

</div>
<div class="row">

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="<?php echo $user->emailid; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Mobile Number</label>
<input type="text" name="mobile" class="form-control" value="<?php echo $user->mobilenumber; ?>">
</div>
</div>

<button class="btn btn-primary">Update Profile</button>

</form>

</div>

</div>

</div>

</body>
</html>