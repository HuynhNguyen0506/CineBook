<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CinemaController extends Controller
{
    public function cinemas(){
        return view('admin.cinemas.index');
    }
}
