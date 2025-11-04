<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminMainController extends Controller
{
    public function index(){
        return view('admin.admin');
    }
    public function setting(){
        return view('admin.settings');
    }
    public function manage_user(){
        return view('admin.user.manage');
    }
    public function cart_history(){
        return view('admin.cart.history');
    }
    public function schedule(){
        return view('admin.schedule.manage');
    }
}
