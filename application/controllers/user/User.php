<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller{

public function login()
{

if($this->input->post())
{

$email = $this->input->post('email');
$password = md5($this->input->post('password'));

$this->load->model('user_model');

$user = $this->user_model->check_login($email,$password);

if($user)
{

$data = array(
'user_id' => $user->id,
'username' => $user->firstname
);

$this->session->set_userdata($data);

$this->session->set_flashdata('success','Login successfully');
redirect('dashboard');

}
else
{
$this->session->set_flashdata('error','Invalid Login');
redirect('login');
}

}      

$this->load->view('user/login');

}

public function register()
{

if($this->input->post())
{

$data = array(

'firstname' => $this->input->post('first_name'),
'lastname' => $this->input->post('last_name'),
'emailid' => $this->input->post('email'),
'mobilenumber' => $this->input->post('mobile'),
'userpassword' => md5($this->input->post('password')),
'regDate' => date('Y-m-d H:i:s'),
'isActive'=> 1,
'LastUpdateDate'=> date('Y-m-d H:i:s')
);

$this->load->model('user_model');
$this->user_model->insert_user($data);

$this->session->set_flashdata('success','Registration Successfully');
redirect('login');

}
else{
    $this->load->view('user/register');
}
}public function profile()
{ 

if(!$this->session->userdata('user_id'))
{
redirect('login');
}

$this->load->model('user_model');

$id = $this->session->userdata('user_id');

$data['user'] = $this->user_model->get_user($id);

$this->load->view('user/profile',$data);

}
public function logout()
{
$this->session->sess_destroy();

$this->session->set_flashdata('success','Logged Out Successfully');

redirect('login');
}

public function dashboard()
{
$this->load->view('user/dashboard');
}

 public function change_password()
{
$this->load->view('user/change_password');
}

public function update_profile()
{

$id = $this->input->post('id');

$data = array(

'firstname' => $this->input->post('first_name'),
'lastname' => $this->input->post('last_name'),
'emailid' => $this->input->post('email'),
'mobilenumber' => $this->input->post('mobile')

);

$this->load->model('user_model');

$this->user_model->update_user($id,$data);
$this->session->set_userdata('username', $this->input->post('first_name'));
// redirect('index.php/user/user/profile');

$this->session->set_flashdata('success','Profile updated Successfully');//Successfully msg show
redirect('profile');

}

public function update_password()
{
    $this->load->model('user_model');

    $id = $this->session->userdata('user_id');

    $current = md5($this->input->post('current_password'));
    $new = $this->input->post('new_password');
    $confirm = $this->input->post('confirm_password');

    $user = $this->user_model->get_user($id);

    // ❌ Wrong current password
    if($user->userpassword != $current)
    {
        $this->session->set_flashdata('error','Current password incorrect');
        redirect('change_password');
    }

    // ❌ New password mismatch
    if($new != $confirm)
    {
        $this->session->set_flashdata('error','New password and confirm password not match');
        redirect('change_password');
    }

    // ✅ Update password
    $data = array(
        'userpassword' => md5($new)
    );

    $this->user_model->update_user($id,$data);

    $this->session->set_flashdata('success','Password Changed Successfully');
    redirect('change_password');
}

// public function status(){
//      $this->load->model('User_model');
//      $this->User_model->change_status($id);
//      redirect('admin/users');
// }
}