<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
class BookingExport implements FromView
{
    private $bookings;
    
    public function __construct($data) {
        $this->bookings = $data['bookings'];
    }

    public function view(): View
    {
        return view('admin.report.booking-export', [
            'bookings' => $this->bookings
        ]);
    }
}
