<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use Session;
use Hash;

class LoginController extends Controller
{
    public  function login_form(){
        return view('login.Login');
    }

    public function login(Request $request){
        $request->validate(
            [
                'email'=>'required|email',
                'password'=>'required|min:5|max:15'
            ]
            );
            $email=$request->input('email');
            $password=$request->input('password');


        

            if(Auth::attempt(['email'=>$email,'password'=>$password])){
                $user=User::where('email',$email)->first();
                if($user->user_type=='admin'){
                    $request->session()->put('adminId', $user->id);
                 return redirect('admin/admin_form')->with('success', 'Login successfully');
                }
                else{
                $request->session()->put('loginId',$user->id);

                return redirect('user/user_form')->with('success','Login successfully');
                }
            }
            else{
                return back()->with('fail','Invalid Login');
            }
    }

    public function logout(){

        if(Session::has('loginId')){
         Session::pull('loginId');

        return redirect('/');

        }
        elseif(Session::has('adminId')){
            Session::pull('adminId');

        return redirect('/');

        }
    }

    public function forgot_form(){
        return view('login\forgot');
    }
}
