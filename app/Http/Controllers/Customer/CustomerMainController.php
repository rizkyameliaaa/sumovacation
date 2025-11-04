<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerMainController extends Controller
{
    public function profile(){
        return view('customer.profile');
    }
    public function opentrip(){
        return view('customer.opentrip');
    }
    public function privatetrip(){
        return view('customer.privatetrip');
    }
}
