<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    padding:20px;
}

</style>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
</head>
<body>
    <div class="main" ng-app="userApp" ng-controller="userController">
        <div class="sidebar">
            <h2>Admin panel</h2>
            <a href="<?php echo base_url('index.php/admin/admin/dashboard'); ?>">Dashboard</a>
            <a href="<?php echo base_url('index.php/admin/admin/manage_users'); ?>">Users</a>
            <a href="<?php echo base_url('index.php/admin/admin/login'); ?>">Logout</a>
        </div>
        <div class="col-md-10 content">
            <h3>Users Details</h3>
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>First name</th>
                    <th>Second name</th>
                    <th>Email id </th>
                    <th>Reg date </th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
</thead>
<tbody>
<?php $i=1; foreach($users as $row){?>
<tr>

<td><?php echo $i++; ?></td>

<td>
<span ng-hide="editId == <?php echo $row->id ?>">
<?php echo $row->firstname ?>
</span>

<input ng-show="editId == <?php echo $row->id ?>" 
type="text"
ng-model="editData.firstname">

</td>


<td>

<span ng-hide="editId == <?php echo $row->id ?>">
<?php echo $row->lastname ?>
</span>

<input ng-show="editId == <?php echo $row->id ?>" 
type="text"
ng-model="editData.lastname">

</td>


<td>

<span ng-hide="editId == <?php echo $row->id ?>">
<?php echo $row->emailid ?>
</span>

<input ng-show="editId == <?php echo $row->id ?>"
type="text"
ng-model="editData.emailid">

</td>
<td>
<?php echo $row->regDate ?>

<td>
<?php if($row->active == 1){ ?>
<span style="color:green;">Active</span>
<?php } else { ?>
<span style="color:red;">Inactive</span>
<?php } ?>
</td>

<td>

<button ng-click="startEdit(<?php echo $row->id ?>,
'<?php echo $row->firstname ?>',
'<?php echo $row->lastname ?>',
'<?php echo $row->emailid ?>')" 
style="border:none;background:none;color:blue;">

<i class="fa fa-edit"></i>
</button>

<button ng-show="editId == <?php echo $row->id ?>" 
ng-click="updateUser(<?php echo $row->id ?>)" 
style="border:none;background:none;color:green;">

<i class="fa fa-save"></i>
</button>

<button ng-click="deleteUser(<?php echo $row->id ?>)" 
style="border:none;background:none;color:red;">

<i class="fa fa-trash"></i>
</button>

</td>

</tr>
<?php }?>
</tbody>
            </table>
        </div>
    </div>
<script>

var app = angular.module('userApp', []);

app.controller('userController', function($scope,$http){

$scope.editId = null;
$scope.editData = {};

$scope.startEdit = function(id,firstname,lastname,emailid){

$scope.editId = id;

$scope.editData.firstname = firstname;
$scope.editData.lastname = lastname;
$scope.editData.emailid = emailid;
};

$scope.updateUser = function(id){

$http.post("<?php echo base_url('index.php/admin/admin/update_user')?>",{

id:id,
firstname:$scope.editData.firstname,
lastname:$scope.editData.lastname,
emailid:$scope.editData.emailid

}).then(function(response){

alert("User Updated Successfully");

$scope.editId = null;

location.reload(); //update value show
});

};

$scope.deleteUser = function(id){

if(confirm("Are you sure?")){

$http.get("<?php echo base_url('index.php/admin/admin/delete_user/')?>"+id)

.then(function(response){

alert("User Deleted Successfully");

location.reload();

});

}

};

});

</script>
</body>
</html>