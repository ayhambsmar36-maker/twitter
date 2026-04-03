<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class adminControlPanelController extends Controller
{
    public function index(){
      dd('proccessing');

        return view ('admin');
    }
}
