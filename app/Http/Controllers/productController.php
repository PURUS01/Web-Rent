<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\productController;



use App\Models\User;
use App\Models\RentHouse;
use App\Models\Vehicle;

// use Illuminate\Http\Request;
use Session;
use Carbon\Carbon;
use App\Models\SendRequest;


class productController extends Controller
{
    public function index(){
        $data=array();
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();
        }
        return view('nav_content.index',compact('data'));
    }

    public function contact(){
        $data=array();
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();
        }
        return view('nav_content.contact',compact('data'));
    }

    public function sales_form(){
        $houses=RentHouse::where('method','=','sale')->latest()->get();
        $vehicles=Vehicle::where('method','=','sale')->latest()->get();
        // $products=$houses->merge($vehicles);
        $data=array();
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();
        }

        return view('nav_content.salePage',compact('houses','vehicles','data'));
    }

    public function showProduct(){
        $house=RentHouse::where('method','rent')->latest()->get();
        $vehicle=Vehicle::where('method','rent')->latest()->get();

        $houses=RentHouse::where('method','rent')->count();
        $vehicles=Vehicle::where('method','rent')->count();

        $count=$houses+$vehicles;

        // $products=$house->merge($vehicle);
        

        $data=array();
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();
        }
        return view('nav_content.show',['house' => $house,'vehicle' => $vehicle],compact('data','count'));
    }
    public function view_product($category,$id){
        $data=array();
        $product;
        $user;
        $requestes=array();
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();
            $requestes=SendRequest::where('from_id',$data->id)->count();
        }
        if($category=='vehicle'){
        $product=Vehicle::find($id);
        $userId=$product->user_id;
        $user=User::find($userId);
        // return view('nav_content.view_product',compact('vehicle','category','user','data'));
        }
        elseif($category=='house'){
            $product=RentHouse::find($id);
            $userId=$product->user_id;
        $user=User::find($userId);
        // return view('nav_content.view_product',compact('vehicle','category','user','data'));
            // return view('nav_content.view_product',compact('house','category','user','data'));

        }
        else{
            return back()->with('fail','not matched');
        }
        
        return view('nav_content.view_product',compact('product','user','data','requestes'));

    }
    public function ShowAllProduct($category){
        $data=array();
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();
        }
        if($category=='house'){
        $houses=RentHouse::where('method','=','rent')->latest()->get();
        // $current_time=Carbon::now();
        // $sixHours=$current_time->subHours(-12);
        return view('nav_content.home_product',['houses' => $houses],compact('data'));
        }
        elseif($category=='vehicle'){
            $vehicles=Vehicle::latest()->get();
        // $current_time=Carbon::now();
        // $twelveHours=$current_time->subHours(-12);
        return view('nav_content.vehicle_product',['vehicles' => $vehicles],compact('data'));
        }

    }

    public function requested($category,$to_id,$product_id){
        $data=array();
        if(Session::has('loginId')){
            $data=User::where('id','=',Session::get('loginId'))->first();

            if($data->id != $to_id){
            $requestes=new SendRequest;
            $requestes->from_id=$data->id;
            $requestes->to_id=$to_id;
            $requestes->property_id=$product_id;
            $requestes->email=$data->email;
            $requestes->name=$data->username;

            if($category=='house'){
                $house=RentHouse::find($product_id);
                $requestes->category_type=$house->category_type;
                $requestes->method_type=$house->method;
            }
            elseif($category=='vehicle'){
                $vehicle=Veicle::find($product_id);
                $requestes->category_type=$vehicle->category_type;
                $requestes->method_type=$vehicle->method;
            }
            $out=$requestes->save();

            if($out){
            return back()->with('success','successfully request sent');

            }
            else{
            return back()->with('fail','Request failed');

            }
        }
        else{
            return back()->with('fail','You cant request to your post');
        }
        }
        else{
            return redirect(route('user/Login'))->with('fail','You have to login');
        }
    }

}
