

<!-- ======= Header ======= -->
<div class="container">
    <nav class="navbar justify-content-center">

  <h2><a href="/" class="text-dark"><span class="text-dark"><span class="h1">R</span>ent</span><span style="color: red"><span class="h1">S</span>pot</span></a></h2>
  <a href="{{route('user.add_product')}}" class="btn btn-warning btn-md text-dark"><i class="bi bi-plus-circle"></i>Post Ad</a>

  </nav>
  </div>

<header id="header" class="sticky-top d-flex align-items-center">
    <div class="container d-flex align-items-center justify-content-between">

      <h1 class="logo"><a href="/"><img class="rounded-circle"  src="{{asset('assets/img/logo.png')}}" width="40" height="50" alt="logo">RentSpot</a></h1>

      <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a> -->

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a></li>
          <li><a class="nav-link scrollto {{ request()->is('sales') ? 'active' : '' }}" href="/sales">Sale</a></li>

          <li class="dropdown"><a href="/Show" class="{{ request()->is('category/house','category/vehicle','Show') ? 'active' : '' }}"><span>Categories</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="{{ route('category', ['category' => 'house']) }}">House</a></li>
              <li class="dropdown"><a href="{{ route('category', ['category' => 'vehicle']) }}"><span>Vehicles</span> <i class="bi bi-chevron-right"></i></a>
                <ul>
                  <li><a href="#">Car</a></li>
                  <li><a href="#">Bike</a></li>
                  <li><a href="#">Cycle</a></li>
                  <li><a href="#">Van</a></li>
                  <li><a href="#">Any Vechile</a></li>
                </ul>
              </li>
              <li><a href="{{('Land')}}">Land</a></li>

              {{-- <li><a href="{{('Furnitures')}}">Furniture</a></li> --}}
              <li><a href="{{('Daily')}}">Daily Needs</a></li>
              <li><a href="{{('Party')}}">Any Other Items</a></li>

            </ul>
          </li>
          <li><a class="nav-link scrollto" href="{{route('contact')}}">Contact</a></li>
          @if(Session::has('loginId'))
          <li class="dropdown"><a class="nav-link scrollto {{ request()->is('user/user_form') ? 'active' : '' }}" href="{{route('user/user_form')}}">Dashboard<i class="bi bi-chevron-down"></i></a>
            <ul>
            <li><a class="dropdown-item {{ request()->is('user/sales_product_details') ? 'active' : '' }}" href="{{route('user.sales_product_details')}}">Sales Product</a></li>
            <li><a class="dropdown-item {{ request()->is('user/rent_product_details') ? 'active' : '' }}" href="{{route('user.rent_product_details')}}">Rent Product</a></li>
            <li><a class="dropdown-item {{ request()->is('user/add_product') ? 'active' : '' }}" href="{{route('user.add_product')}}">Add Product</a></li>
          </ul>
            </li>
            <li class="dropdown"><a><span class="text-primary"><img src="{{asset($data->profile)}}" alt="img"  class="rounded-circle" width="30" height="30" style="border: 1px solid white">
              Welcome,{{$data->username}}</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                  <li><a class="dropdown-item text-primary" href="{{route('user.profile_form')}}"><i class="bi bi-person"></i>My Profile</a></li>
                  <li><a class="dropdown-item text-danger" href="{{route('user/Logout')}}"><i class="bi bi-box-arrow-left"></i>Logout</a></li>
              </ul>
            </li>


          {{-- <li><a class="getstarted scrollto" href="{{route('user/user_form')}}">Dashboard</a></li> --}}

          @elseif (Session::has('adminId'))
          <li><a class="getstarted scrollto" href="{{route('admin/admin_form')}}">Dashboard</a></li>

          @else
          <li><a class="getstarted scrollto" href="{{route('user/Login')}}">Login / Register</a></li>
          @endif

        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
    @if(Session::has('loginId'))
    <div class="dropdown">
      <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="dropdownMenu2" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell"></i>
      </button>
      <ul class="dropdown-menu bg-dark" aria-labelledby="dropdownMenu2">
        <li><a class="dropdown-item {{ request()->is('user/sent_requests') ? 'active' : '' }}  text-white" href="{{route('user/sent_requests')}}" type="button">Your Request</a></li>
        <li><a class="dropdown-item {{ request()->is('user/requests_details') ? 'active' : '' }} text-white" href="{{route('user/requests_details')}}" type="button">Received Request</a></li>

      </ul>
    </div>
    @endif
  </header>
  <!-- End Header -->








