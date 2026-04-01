<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $data['title'] = "Bookings List";
        $data['create_url'] = null;
        return view('admin.booking.booking-list',$data);
    }
}
