<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Admin extends BaseController
{
    protected $db;
    protected $builder;

    public function __construct()
    {
        $this->db      = \Config\Database::connect();
        $this->builder = $this->db->table('users');
    }

    public function index()
    {
        $data['title'] = 'User List';

        $this->builder
            ->select('
                users.id,
                users.username,
                users.email,
                users.fullname,
                auth_groups.name AS role
            ')
            ->join(
                'auth_groups_users',
                'auth_groups_users.user_id = users.id',
                'left'
            )
            ->join(
                'auth_groups',
                'auth_groups.id = auth_groups_users.group_id',
                'left'
            );

        $query = $this->builder->get();
        $data['users'] = $query->getResult();

        return view('admin/index', $data);
    }

    public function detail($id = 0)
    {
        $data['title'] = 'User Detail';

        $this->builder
            ->select('
                users.id,
                users.username,
                user_image,
                users.email,
                users.fullname,
                auth_groups.name AS role
            ')
            ->join(
                'auth_groups_users',
                'auth_groups_users.user_id = users.id',
                'left'
            )
            ->join(
                'auth_groups',
                'auth_groups.id = auth_groups_users.group_id',
                'left'
            )
            ->where('users.id', $id);

        $query = $this->builder->get();
        $data['user'] = $query->getRow();

        if(empty($data['user'])){
        return redirect()->to('/admin');
        }

        return view('admin/detail', $data);
    }
}
