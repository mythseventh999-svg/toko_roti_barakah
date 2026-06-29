<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends MY_Model
{
    protected $table = 'users';

    public function authenticate($email, $password)
    {
        if ($this->ready()) {
            $query = $this->db->where('email', $email)->where('status', 'active')->get($this->table);
            if ($query && $query->num_rows()) {
                $user = $query->row_array();
                return password_verify($password, $user['password']) ? $this->public_user($user) : FALSE;
            }
        }

        foreach ($this->demo_users() as $user) {
            if ($user['email'] === $email && $user['status'] === 'active' && password_verify($password, $user['password'])) {
                return $this->public_user($user);
            }
        }

        return FALSE;
    }

    public function all()
    {
        if ($this->ready()) {
            $query = $this->db->order_by('created_at', 'DESC')->get($this->table);
            if ($query) {
                return $query->result_array();
            }
        }

        return $this->demo_users();
    }

    public function find($id)
    {
        if ($this->ready()) {
            $query = $this->db->where('id', $id)->get($this->table);
            if ($query && $query->num_rows()) {
                return $query->row_array();
            }
        }

        foreach ($this->demo_users() as $user) {
            if ((int) $user['id'] === (int) $id) {
                return $user;
            }
        }

        return NULL;
    }

    public function email_exists($email, $ignore_id = NULL)
    {
        if (!$this->ready()) {
            foreach ($this->demo_users() as $user) {
                if ($user['email'] === $email && (int) $user['id'] !== (int) $ignore_id) {
                    return TRUE;
                }
            }
            return FALSE;
        }

        $this->db->where('email', $email);
        if ($ignore_id) {
            $this->db->where('id !=', $ignore_id);
        }

        return $this->db->count_all_results($this->table) > 0;
    }

    public function create_customer($data)
    {
        $data['role'] = 'pelanggan';
        $data['status'] = 'active';
        return $this->save($data);
    }

    public function save($data, $id = NULL)
    {
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }

        $data['updated_at'] = $this->now();

        if (!$this->ready()) {
            return TRUE;
        }

        if ($id) {
            return $this->db->where('id', $id)->update($this->table, $data);
        }

        $data['created_at'] = $this->now();
        return $this->db->insert($this->table, $data);
    }

    public function delete($id)
    {
        return $this->ready() ? $this->db->where('id', $id)->delete($this->table) : TRUE;
    }

    public function count_customers()
    {
        if ($this->ready()) {
            return (int) $this->db->where('role', 'pelanggan')->count_all_results($this->table);
        }

        return 1;
    }

    private function public_user($user)
    {
        return array(
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => isset($user['phone']) ? $user['phone'] : '',
            'address' => isset($user['address']) ? $user['address'] : '',
            'role' => $user['role'],
            'status' => $user['status']
        );
    }

    private function demo_users()
    {
        return array(
            array('id' => 1, 'name' => 'Admin Barakah', 'email' => 'admin@barakah.test', 'password' => '$2y$10$iw/2g9NPELKLL3XMi9pdduBJ9Qc0wEe3g.Z.5qFtn4tbBLq6v28uq', 'phone' => '081234560001', 'address' => 'Toko Roti Barakah', 'role' => 'admin', 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')),
            array('id' => 2, 'name' => 'Kasir Barakah', 'email' => 'kasir@barakah.test', 'password' => '$2y$10$XhcrEnNneqr0UJtUCsCtZeNqRedUd5.p/qCWW2nDsttm95sRVCwQi', 'phone' => '081234560002', 'address' => 'Toko Roti Barakah', 'role' => 'kasir', 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')),
            array('id' => 3, 'name' => 'Pelanggan Demo', 'email' => 'pelanggan@barakah.test', 'password' => '$2y$10$0oj2gt.fl7RK.U.1cOIMUemXDbvbHTF7MrKTPvj/ijbPxiRS3XH.K', 'phone' => '081234560003', 'address' => 'Jl. Mawar No. 21, Bandung', 'role' => 'pelanggan', 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'))
        );
    }
}
