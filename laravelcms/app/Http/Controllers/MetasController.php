<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use DB;
class MetasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    function addmetafield()
    {
        $fieldType = [
            'text',
            'textarea',
            'checkbox',
            'radio',
            'dropdown'=>[]
        ];
        echo view(
            'meta.addmeta', 
            [
                'fieldType'    =>  $fieldType,
            ]
        )->render();
    }

}