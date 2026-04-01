<?php

namespace App\Http\Controllers\Admin;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $data['title'] = "User List";
        $data['create_url'] = route('users.create');
        return view('admin.user.user-list',$data);
    }
    public function edit($id)
    {
        $data['title'] = "Edit User";
        $data['user'] = User::role('CLIENT')->find($id);
        $data['back_url'] = route('users.index');
        return view('admin.user.user-create-edit',$data);
    }
}
