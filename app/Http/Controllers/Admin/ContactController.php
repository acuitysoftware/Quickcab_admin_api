<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $data['title'] = "Contact List";
        $data['create_url'] = route('admin.dashboard');
        return view('admin.contact.contact-list',$data);
    }
}
