<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MonitoringSantriController extends Controller
{
    public function index()
    {
        return view('monitoringsantri.index');
    }
}
