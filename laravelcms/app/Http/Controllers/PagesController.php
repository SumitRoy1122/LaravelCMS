<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use DB;
class PagesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    function addapage()
    {
        $layout = \App\Helpers\SiteAssets::getlayout();
        $getForm = \App\Helpers\SiteAssets::getform();
        $customes = File::allFiles(resource_path('views/customs'));
        $status = array('Publish','Hide');
        return view(
            'page.addapage', 
            [
                'layout'    =>  $layout,
                'getForm'   =>  $getForm,
                'customes'  =>  $customes,
                'status'    =>  $status
            ]
        );
    }
}