<?php

namespace App\Livewire\Traits;

trait AlertMessage
{
    public function showToastr($type,$text,$redirect=true)
    {
        if($redirect)
            session()->flash($type,$text);
        else
            $this->dispatch('toastr', ['type' => $type, 'msg' => $text]);
    }

    public function showModal($type,$title,$text)
    {
        $this->dispatch('swal:modal', [
            'type'  => $type,
            'title' => $title,
            'text'  => $text,
        ]);
    }

    public function showConfirmation($type,$title,$text,$confirmText,$method,$params=[])
    {
         //$this->dispatch("swal:confirm");
         $data =[
            'type'        => $type,
            'title'       => $title,
            'text'        => $text,
            'confirmText' => $confirmText,
            'method'      => $method,
            'params'      => $params, 
            'callback'    => '', 
         ];
        $this->dispatch("swal:confirm", $data);
    }
}
