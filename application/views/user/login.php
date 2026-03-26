<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- jQuery (required) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<style>
body{
background: linear-gradient(135deg,#1e3c72,#2a5298);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.login-box{
width:400px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

#toast-container {
    position: fixed;
    top: 20px;
    right:20px;
    z-index: 999;
}

.toast{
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

.toast.show{
    opacity: 1;
    transform: translateX(-10px);
}

.toast.success{
    background-color: #28a745;
}

.toast.error{
    background-color: #dc3545;
}
.alert{
    text-align:center;
    margin-bottom:15px;
    border-radius:6px;
}

</style>
</head>
<body>
<div class="login-box">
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

<h3 class="text-center mb-4">User Login</h3>

<form method="post" action="<?php echo base_url('login'); ?>">

<div class="mb-3">
<input type="email" name="email" class="form-control" placeholder="Enter Email" required>
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Enter Password"  required>
</div>

<button class="btn btn-primary w-100">Login</button>

</form>

<div class="text-center mt-3">

<a href="<?php echo base_url('register'); ?>">Register an Account</a>

<br>

<a href="<?php echo base_url(); ?>">Back to Home page</a>

</div>

</div>

</body>
</html>