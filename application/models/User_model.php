<?php
class User_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function insert_user($data)
    {
       return $this->db->insert('users',$data);
    }

    public function check_login($email,$password)
    {

        $this->db->where('emailid',$email);
        $this->db->where('userpassword',$password);
        $this->db->where('active',1);
        $query = $this->db->get('users');
        return $query->row();
    }

    public function get_user($id)//user table
    {
        $this->db->where('id',$id);
        $query = $this->db->get('users');//id match krna
        return $query->row();//user ka record return
    }

    public function update_user($id,$data){

      $this->db->where('id',$id);
      $this->db->update('users',$data);

    }

    public function total_users()
    {
       return $this->db->count_all('users');
    }

    public function users_last_10_days()
    {
      $date = date('Y-m-d H:i:s', strtotime('-10 days'));
      $this->db->where('regDate >=', $date);
      return $this->db->count_all_results('users');
    }
    public function users_last_30_days()
    {
      $date = date('Y-m-d H:i:s', strtotime('-30 days'));
      $this->db->where('regDate >=', $date);
      return $this->db->count_all_results('users');
    }

    public function admin_login($username,$password)
    {
      $this->db->where('username',$username);
      $this->db->where('password',$password);
      $query = $this->db->get('admin');
      return $query->row();
    }

    public function get_all_users()
    {
      $query= $this->db->get('users');
      return $query->result();
    }

    public function delete_user($id)
    {
      $this->db->where('id',$id);
      $this->db->delete('users');
    }

    public function get_user_by_id($id)
    {
      $this->db->where('id',$id);
      return $this->db->get('users')->row();
    }

    public function status($id){
       $this->db->set('active','active-1','false');
       $this->db->where($id);
       $this->db->update($id);
    }

}