<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function ibexcard() {
        return view('services.ibex');
    }

    public function mobile() {
        return view('services.mobile');
    }

    public function system() {
        return view('services.system');
    }

    public function website() {
        return view('services.website');
    }

    public function elearning() {
        return view('services.elearning');
    }

    public function price() {
        return view('services.price');
    }
}