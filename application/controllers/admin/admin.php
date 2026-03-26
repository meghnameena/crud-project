<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller{

public function login()
{

if($this->input->post())
{

$username = $this->input->post('username');
$password = md5($this->input->post('password'));

$this->load->model('User_model');

$admin = $this->User_model->admin_login($username,$password);

if($admin)
{

$data = array(
'admin_id' => $admin->id,
'admin_name' => $admin->username
);

$this->session->set_userdata($data);

redirect('admin/dashboard');

}
else
{
echo "Invalid Login";
}

}

$this->load->view('admin/login');

}

public function dashboard()
{

$this->load->model('User_model');

$data['total_users']=$this->User_model->total_users();
$data['users_10_days']=$this->User_model->users_last_10_days();
$data['users_30_days']=$this->User_model->users_last_30_days();

$this->load->view('admin/dashboard',$data);
}

public function users()
{
    $this->load->model('User_model');
    $data['users']=$this->User_model->get_all_users();
    $this->load->view('admin/manage_users',$data);
}

public function delete_user($id){
    $this->load->model('User_model');
    $this->User_model->delete_user($id);
    $this->session->set_flashdata('success','User delete successfully');
    redirect('admin/users');
}

public function edit_user($id){
    $this->load->model('User_model');
    $data['user'] = $this->User_model->get_user_by_id($id);
    $this->load->view('admin/edit_user',$data);
}

public function update_user(){

$this->load->model('User_model');

// Angular JSON data read
$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];

$update = [
'firstname'=>$data['firstname'],
'lastname'=>$data['lastname'],
'emailid'=>$data['emailid']
];

$this->User_model->update_user($id,$update);

echo json_encode(['status'=>'success']);

}


// public function status(){
//      $this->load->model('User_model');
//      $this->User_model->change_status($id);
//      redirect('admin/users');
// }


}