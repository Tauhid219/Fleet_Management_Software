<?php
class Admin_model extends CI_Model
{
    /** Columns of `admin` that may be sent to the browser. Never the password. */
    const PUBLIC_COLUMNS = 'admin.id, admin.name, admin.email, admin.role';

    /** Returns the admin user, or null when the login is wrong. */
    public function login($email, $password)
    {
        // An email can also belong to a driver or customer, who may not log in here.
        $users = $this->db->where(['email' => $email, 'role' => 'admin'])->get('admin')->result();
        foreach ($users as $user) {
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        return null;
    }

    public function find($id)
    {
        return $this->db->select(self::PUBLIC_COLUMNS)->where('id', $id)->get('admin')->row();
    }

    /**
     * Password part of an insert or update. Empty when no password was given,
     * so that an update keeps the old one.
     */
    public function password_fields($password)
    {
        if (!is_string($password) || $password === '') {
            return [];
        }
        return ['password' => password_hash($password, PASSWORD_DEFAULT)];
    }
}
