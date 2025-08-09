<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Auth;
use Hash;
use App\Models\Admin;
use App\Models\User;
use App\Models\RentHouse;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Models\SendRequest;
use Session;

class userController extends Controller
{
    public function user_form(){
        $data=array();
        $products_rent=null;
        $products_sale=null;

        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();

            $products_house_r = RentHouse::where('user_id', '=', $data->id)->latest()->whereIn('method', ['rent'])->get();
            $products_vehicle_r = Vehicle::where('user_id', '=', $data->id)->latest()->whereIn('method', ['rent'])->get();

            $products_house_s = RentHouse::where('user_id', '=', $data->id)->latest()->whereIn('method', ['sale'])->get();
            $products_vehicle_s = Vehicle::where('user_id', '=', $data->id)->latest()->whereIn('method', ['sale'])->get();



            $products_rent =$products_house_r->merge($products_vehicle_r);

            $products_sale=$products_house_s->merge($products_vehicle_s);

        }

        return view('users.user',compact('data','products_rent','products_sale'));
    }


    public function profile_form(){

        $data=array();
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();
        }
        return view('users.profile',compact('data'));
    }

    public function update_details(Request $request,$id){
        $request->validate([
            'username'=>'required|min:5|max:15',
            'address'=>'required',
            'phone_number'=>'required|min:10|max:10',
        ]);

        $user=User::find($id);
        if($user){
        $user->username=$request->input('username');
        $user->address=$request->input('address');
        $user->phone_number=$request->input('phone_number');

        $user->save();
        return back()->with('success','Details updated succesfully');
        }
        else{
        return back()->with('fail','updated failed');

        }





    }
    public function update_profile(Request $request,$id){
        $user=User::find($id);
        if($request->hasfile('image')){
        $prof=$request->validate([
                 'image'=>'required|image|mimes:jpeg,jpg,png|max:10000'
             ]);
             if($prof){

                $profile_path=('Users/userId'.$user->id.'/Profiles/'.$user->profile);

                if(file_exists($profile_path)){

                    // User::where('profile', $user->profile)->delete();
                    unlink($profile_path);

                }
                $file_path='Users/'.$user->id.'/Profiles/';
                $image=$request->file('image');
                $extension=$image->getClientOriginalExtension();
                $fileName=time().'.'.$extension;

                $image->move('Users/'.$user->id.'/Profiles/',$fileName);

                $user->profile=$file_path.$fileName;


                $user->save();

            //  $request->image->move(public_path('profiles'),$imageName);

             return back()->withSuccess("uploaded successfully");
             }
             else{
             return back()->with('fail',"Profile Uploaded Failed");

             }
            }
            else{
                return back()->with('fail','Select the image');
            }
    }

    public function remove_profile($id){
        $user=User::find($id);
        $profile_path=($user->profile);

        if(file_exists($profile_path)){

            // User::where('profile', $user->profile)->delete();
            unlink($profile_path);
            $user->profile='assets/img/default_profile/profile.png';
            $user->save();
            return back()->with('success','Profile removed');
        }
        else{
            return back()->with('fail','File not exist');

        }
    }


    public function update_password(Request $request,$id){
        $request->validate([
            'current_password'=>'required',
            'password'=>'required|confirmed|min:5|max:15',
            'password_confirmation'=>'required'
        ]);

        $currentPassword=$request->input('current_password');
        $newPassword=$request->input('password');
        if(Auth::attempt(['id'=>$id,'password'=>$currentPassword])){
            $user=User::find($id);
            $user->password=hash::make($newPassword);
            $user->save();

            return back()->withSuccess("updated successfully");
        }
        else{
        return back()->with('fail','updated failed');

        }
    }


    public function addProduct_form(){
        $data=array();
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();
        }
        return view('users.addProduct',compact('data'));
    }

    public function add_products(Request $request,$id){
        $category=$request->input('category');
        $method=$request->input('method');

        if($category=='house'){
        $validated=$request->validate([
            'address'=>'required',
            'province'=>'required',
            'city'=>'required',
            'rooms'=>'required|numeric',
            'bath'=>'required|numeric',
            'price'=>'required|numeric',
            'contact'=>'required|min:10|max:10',
            'firstImg'=>'required|image|mimes:jpeg,jpg,png|max:10000',
            'secondImg'=>'required|image|mimes:jpeg,jpg,png|max:10000',
            'thirdImg'=>'required|image|mimes:jpeg,jpg,png|max:10000'


        ]);

        if($validated){
            $house=new RentHouse;

            $house->user_id=$id;
            $house->method=$method;
            $house->category_type=$category;
            $house->address=$request->input('address');
            $house->province=$request->input('province');
            $house->city=$request->input('city');
            $house->rooms=$request->input('rooms');
            $house->bathrooms=$request->input('bath');
            $house->price=$request->input('price');
            $house->contact_number=$request->input('contact');
            $house->further_details=$request->input('further');

            $saved=$house->save();

            if($saved){
                $file_path='Products/'.$category.'/productId'.''.$house->id.'/userId'.$id.'/Images/';
            $image1=$request->file('firstImg');
                $extension=$image1->getClientOriginalExtension();
                $fileName1=uniqid('', true) .'.'.$extension;

                $house->first_img=$file_path.$fileName1;

                $image2=$request->file('secondImg');
                $extension=$image2->getClientOriginalExtension();
                $fileName2=uniqid('', true) .'.'.$extension;

                $house->second_img=$file_path.$fileName2;

                $image3=$request->file('thirdImg');
                $extension=$image3->getClientOriginalExtension();
                $fileName3=uniqid('', true) .'.'.$extension;

                $house->third_img=$file_path.$fileName3;

                $saved=$house->save();

                if($saved){
                $image1->move($file_path,$fileName1);
                $image2->move($file_path,$fileName2);
                $image3->move($file_path,$fileName3);

                return back()->with('success','Product add successfully');

                }
                else{
                return back()->with('fail','Something wrong to add images product');

                }
            }
            else{
                return back()->with('fail','Something wrong to add product');

            }

        }
    }
    elseif($category=='vehicle'){
        $validated=$request->validate([

            'vehicle-type'=>'required',
            'address'=>'required',
            'province'=>'required',
            'city'=>'required',
            'price'=>'required|numeric',
            'contact'=>'required|min:10|max:10',
            'firstImg'=>'required|image|mimes:jpeg,jpg,png|max:10000',
            'secondImg'=>'required|image|mimes:jpeg,jpg,png|max:10000',
            'thirdImg'=>'required|image|mimes:jpeg,jpg,png|max:10000'


        ]);

        if($validated){
            $vehicle=new Vehicle;

            $vehicle->user_id=$id;
            $vehicle->method=$method;
            $vehicle->category_type=$category;
            $vehicle->vehicle_type=$request->input('vehicle-type');
            $vehicle->address=$request->input('address');
            $vehicle->province=$request->input('province');
            $vehicle->city=$request->input('city');
            $vehicle->price=$request->input('price');
            $vehicle->price=$request->input('price');
            $vehicle->contact_number=$request->input('contact');
            $vehicle->further_details=$request->input('further');

            $saved=$vehicle->save();

            if($saved){
                $file_path='Products/'.$category.'/productId'.''.$vehicle->id.'/userId'.$id.'/Images/';
            $image1=$request->file('firstImg');
                $extension=$image1->getClientOriginalExtension();
                $fileName1=uniqid('', true) .'.'.$extension;

                $vehicle->first_img=$file_path.$fileName1;

                $image2=$request->file('secondImg');
                $extension=$image2->getClientOriginalExtension();
                $fileName2=uniqid('', true) .'.'.$extension;

                $vehicle->second_img=$file_path.$fileName2;

                $image3=$request->file('thirdImg');
                $extension=$image3->getClientOriginalExtension();
                $fileName3=uniqid('', true) .'.'.$extension;

                $vehicle->third_img=$file_path.$fileName3;

                $saved=$vehicle->save();

                if($saved){
                $image1->move($file_path,$fileName1);
                $image2->move($file_path,$fileName2);
                $image3->move($file_path,$fileName3);

                return back()->with('success','Product add successfully');

                }
                else{
                return back()->with('fail','Something wrong to add images product');

                }
            }
            else{
                return back()->with('fail','Something wrong to add product');

            }

        }

    else{
        return back()->with('fail','Category is not matched');
    }

}
else{
    return back()->with('fail','Something wrong your in Method type ');

}
    }

    public function salesProductDetails_form(){
        $data=array();
        $products=null;
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();
            $products_house = RentHouse::where('user_id', '=', $data->id)->latest()->whereIn('method', ['sale'])->get();

            $products_vehicle = Vehicle::where('user_id', '=', $data->id)->latest()->whereIn('method', ['sale'])->get();

            // $products=$products_house->merge($products_vehicle);
            $house=RentHouse::where('user_id', '=', $data->id)->latest()->whereIn('method', ['sale'])->count();
            $vehicle=Vehicle::where('user_id', '=', $data->id)->latest()->whereIn('method', ['sale'])->count();
            $count=$house+$vehicle;

        }
        return view('users.salesProduct',compact('data','products_house','products_vehicle','count'));
    }

    public function rentProductDetails_form(){
        $data=array();
        // $products=null;

        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();

            $products_house = RentHouse::where('user_id', $data->id)->whereIn('method', ['rent'])->latest()->get();
            $products_vehicle = Vehicle::where('user_id', $data->id)->whereIn('method', ['rent'])->latest()->get();

            // $products=$products_house->merge($products_vehicle);

            $house=RentHouse::where('user_id', $data->id)->whereIn('method', ['rent'])->latest()->count();
            $vehicle=Vehicle::where('user_id', $data->id)->whereIn('method', ['rent'])->latest()->count();
            $count=$house+$vehicle;
        }
        return view('users.rentProduct',compact('data','products_vehicle','products_house','count'));
    }

    public function delete_products($category,$id){

        if($category=='house'){
            $house=RentHouse::where('id',$id);
            $res=$house->delete();
            if($res){
                return back()->with('success','Product Deleted Succesfully');
            }
            else{
                return back()->with('fail','Product Deleted Failed');

            }
        }
        elseif($category=='vehicle'){
            $vehicle=Vehicle::where('id',$id);
            $res=$vehicle->delete();
            if($res){
                return back()->with('success','Product Deleted Succesfully');
            }
            else{
                return back()->with('fail','Product Deleted Failed');

            }
        }
    }


    public function request_form(){


        $data=array();

       
    
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();

            $requests=SendRequest::where('to_id',$data->id)->get();
            // $house=RentHouse::where('method','rent')->get();
            
           
            
        }
        return view('users.requests',compact('data','requests'));
    }

    public function sent_request_form(){
        $data=array();

        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();

            $sent=SendRequest::where('from_id',$data->id)->get();

        }
        
        return view('users.sent_request',compact('data','sent'));

    }

}
