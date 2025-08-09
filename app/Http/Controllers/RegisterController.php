<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use App\Mail\verifyEmail;

class RegisterController extends Controller
{
    public function register_form(){
        return view('register.Register');
    }

    public function register(Request $request){
        $request->validate(
            [
                'username'=>'required',
                'address'=>'required',
                'phone_number'=>'required|min:10|max:10',
                'gender'=>'required',
                'email'=>'required|email',

                'password'=>'required|confirmed|min:5|max:15',
                'password_confirmation' => 'required'
            ]
            );
            $user=new User;
            $user->username=$request->input('username');
            $user->user_type="user";
            $user->address=$request->input('address');
            $user->phone_number=$request->input('phone_number');
            $user->gender=$request->input('gender');
            $user->email=$request->input('email');
            $user->password=Hash::make($request->input('password'));

            $mail=$request->input('email');

            try{

                Mail::to($mail)->send(new verifyEmail($user));

                $result=$user->save();
                if($result){
                return redirect('user/Login')->with('success','You have registered successfully');

                }
                else{
                return back()->with('fail','Registration failed');

                }

            }
            catch(Exception $e){
                return back()->with('fail','Enter Valid email address');

            }
    }

}
