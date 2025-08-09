<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Session;
use App\Models\User;
use App\Models\RentHouse;
use App\Models\Vehicle;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('users.user', function ($view) {

            if (Session::has('loginId')) {
                $data = User::find(Session::get('loginId'));
                $products_house_r = RentHouse::where('user_id', '=', $data->id)->latest()->whereIn('method', ['rent'])->get();
                $products_vehicle_r = Vehicle::where('user_id', '=', $data->id)->latest()->whereIn('method', ['rent'])->get();

                $products_house_s = RentHouse::where('user_id', '=', $data->id)->latest()->whereIn('method', ['sale'])->get();
                $products_vehicle_s = Vehicle::where('user_id', '=', $data->id)->latest()->whereIn('method', ['sale'])->get();



                $products_rent =$products_house_r->merge($products_vehicle_r);

                $products_sale=$products_house_s->merge($products_vehicle_s);


                $view->with('products_rent', $products_rent)
                    ->with('products_sale', $products_sale);
            }
        });
    }
}
