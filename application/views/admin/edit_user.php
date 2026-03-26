<!DOCTYPE html>
<html>
<head>

<title>Edit User</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
 
<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
 
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<style>

body{
background:#f4f6f9;
padding:20px;
}

.form-section{
width:600px;
margin-top:30px;
}

.form-section h3{
margin-bottom:20px;
}

</style>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
</head>

<body>

<div class="container-fluid" ng-app="userApp" ng-controller="editController">
<div class="row">

<h3>Edit User</h3>
<hr>

<div class="form-section">

<form>

<input type="hidden" name="id" value="<?php echo $user->id; ?>">

<div class="mb-3">
<label>First Name</label>
<input type="text" name="firstname" class="form-control" value="<?php echo $user->firstname; ?>">
</div>

<div class="mb-3">
<label>Last Name</label>
<input type="text" id=" id" name="lastname" class="form-control" value="<?php echo $user->lastname; ?>">
</div>

<div class="mb-3">
<label>Email</label>
<input type="text" id="emailid" name="emailid" class="form-control" value="<?php echo $user->emailid; ?>">
</div>

<div class="mb-3">
<label>Mobile Number</label>
<input type="text" id="mobilenumber" name="mobilenumber" class="form-control" value="<?php echo $user->mobilenumber; ?>">
</div>

<button type= "submit"class="btn btn-primary" ng-click="updateUser()">Update</button>

</form>

</div>

</div>

</div>
</div>
<script>
    var app = angular.module('userApp',[]);

    app.controller('editController', function($scope,$http){

    $scope.updateUser = function(){

    var data = {
        id: document.getElementById("id").value,
        firstname: document.getElementById("firstname").value,
        lastname: document.getElementById("lastname").value,
        emailid: document.getElementById("emailid").value,
        mobilenumber: document.getElementById("mobilenumber").value
      };

      $http.post("<?php echo base_url('index.php/admin/admin/update_user')?>",data)

      .then(function(response){
        toastr.success("User Update Successfully");
        window.location.href="<?php echo base_url('index.php/admin/admin/users')?>";
      });
    };
    });
</script>
</body>
</html>