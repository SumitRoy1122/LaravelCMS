<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class FormsController extends Controller
{
    function index()
    {
        $allForms = $this->getForms();
    }

    function getForms()
    {
        return $forms = DB::table('forms')->get();
    }
}
