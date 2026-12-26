<?php
class User_model extends CI_Model
{
    public function list()
    {
        return $this->db->select(Admin_model::PUBLIC_COLUMNS)->get('admin')->result();
    }
    public function saveuser($data)
    {
        return $this->db->insert('admin',$this->fields($data));
    }
    public function deleteuser($id)
    {
        $this->db->where('id',$id)->delete('admin');
    }
    public function edituser($id)
    {
        return $this->Admin_model->find($id);
    }
    public function updateuser($data)
    {
        $this->db->where('id',$data['id'])->update('admin',$this->fields($data));
    }
    private function fields($data)
    {
        return ['name'=>$data['name'],'email'=>$data['email'],'role'=>$data['role']]
            + $this->Admin_model->password_fields($data['password'] ?? '');
    }
}
