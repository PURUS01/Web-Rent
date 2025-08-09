<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Session;
use App\Models\User;

class AdminController extends Controller
{


    public function admin_form(){
        $admin=array();
        if(Session::has('adminId')){
            $admin=User::where('id','=',Session::get('adminId'))->first();
        }
        return view('admin.admin',compact('admin'));
    }


    public function profile_form(){
        $admin=array();
        if(Session::has('adminId')){
            $admin=User::where('id','=',Session::get('adminId'))->first();
        }
        return view('admin.admin_profile',compact('admin'));
    }

    public function add_admin(){
        $admin=array();
        if(Session::has('adminId')){
            $admin=User::where('id','=',Session::get('adminId'))->first();
        }
        return view('admin.add_admin',compact('admin'));
    }


    public function user_details(){
        $admin=array();
        if(Session::has('adminId')){
            $admin=User::where('id','=',Session::get('adminId'))->first();
            $users=User::where('user_type','user')->get();
            $count=User::where('user_type','user')->count();
        }
        return view('admin.user_details',compact('admin','users','count'));
    }
}
