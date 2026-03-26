<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- jQuery (required) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<style>

body{
background: linear-gradient(135deg,#11998e,#38ef7d);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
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

.register-box{
width:450px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

</style>
</head>
<body>
<div class="register-box">
<div class="toast-container"></div>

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

<h3 class="text-center mb-4">Register an Account</h3>

<form method="post" action="<?php echo base_url('index.php/user/user/register'); ?>">
<div class="row">
<div class="col-md-6 mb-3">
<input type="text" name="first_name" class="form-control" placeholder="First Name" required>
</div>

<div class="col-md-6 mb-3">
<input type="text" name="last_name" class="form-control" placeholder="Last Name"  required>
</div>

</div>

<div class="mb-3">
<input type="email" name="email" class="form-control" placeholder="Enter Email"  required>
</div>

<div class="mb-3">
<input type="text" name="mobile" class="form-control" placeholder="Mobile Number"  required>
</div>

<div class="row">

<div class="col-md-6 mb-3">
<input type="password" name="password" class="form-control" placeholder="Password"  required>
</div>

<div class="col-md-6 mb-3">
<input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password"  required>
</div>

</div>

<button class="btn btn-success w-100">Register</button>

</form>

<div class="text-center mt-3">

<a href="<?php echo base_url('user/user/login'); ?>">Login Page</a>

</div>

</div>

</body>
</html>