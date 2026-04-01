<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
class CommissionCollectionExport implements FromView
{
    private $collections;
    
    public function __construct($data) {
        $this->collections = $data['collections'];
    }

    public function view(): View
    {
        return view('admin.report.commission-collection-export', [
            'collections' => $this->collections
        ]);
    }
}
