{{-- 



<header id="header" class="sticky-top d-flex align-items-center">
    <div class="container d-flex align-items-center justify-content-between">

      <h1 class="logo"><a href="/"><img class="rounded-circle" src="{{asset('assets/img/logo.png')}}" alt="logo">RentSpot</a></h1>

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

              <li><a href="{{('Party')}}">Party Tents</a></li>
              <li><a href="{{('Furnitures')}}">Furniture</a></li>
              <li><a href="{{('Daily')}}">Daily Needs</a></li>
            </ul>
          </li>
          <li><a class="nav-link scrollto" href="">Contact</a></li>
          <li class="dropdown"><a class="nav-link scrollto {{ request()->is('user/user_form') ? 'active' : '' }}" href="{{route('user/user_form')}}">Dashboard<i class="bi bi-chevron-down"></i></a>
          <ul>
          <li><a class="dropdown-item {{ request()->is('user/sales_product_details') ? 'active' : '' }}" href="{{route('user.sales_product_details')}}">Sales Product</a></li>
          <li><a class="dropdown-item {{ request()->is('user/rent_product_details') ? 'active' : '' }}" href="{{route('user.rent_product_details')}}">Rent Product</a></li>
          <li><a class="dropdown-item {{ request()->is('user/add_product') ? 'active' : '' }}" href="{{route('user.add_product')}}">Add Product</a></li>
        </ul>
          </li>
          <li class="dropdown"><a><span class="text-primary"><img src="{{asset($data->profile)}}" alt="img"  class="rounded-circle" width="30" height="30" onerror="this.src='{{ asset('assets/img/default_profile/profile.png')}}'"  style="border: 1px solid white">
            Welcome,{{$data->username}}</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
                <li><a class="dropdown-item text-primary" href="{{route('user.profile_form')}}"><i class="bi bi-person"></i>My Profile</a></li>
                <li><a class="dropdown-item text-danger" href="{{route('user/Logout')}}"><i class="bi bi-box-arrow-left"></i>Logout</a></li>
            </ul>
          </li>

        </ul>


        <i class="bi bi-list mobile-nav-toggle"></i>

      </nav><!-- .navbar -->

    </div>
    <div class="dropdown">
        <button class="btn btn-warning btn-sm dropdown-toggle" type="button" id="dropdownMenu2" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-bell"></i>Request
        </button>
        <ul class="dropdown-menu bg-dark" aria-labelledby="dropdownMenu2">
          <li><a class="dropdown-item text-primary" href="#" type="button">Your Request</a></li>
          <li><a class="dropdown-item text-warning" href="#" type="button">Received Request</a></li>

        </ul>
      </div>
  </header><!-- End Header -->





{{-- user nav --}}
{{-- <nav class="navbar sticky-bottom navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

      <a class="navbar-brand mb-0 h1" href="{{route('user/user_form')}}"><i class="bi bi-palette-fill"></i>Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="bi bi-list"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link {{ request()->is('user/user_form') ? 'active' : '' }}" aria-current="page" href="{{route('user/user_form')}}"><i class="bi bi-house"></i></a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->is('user/sales_product_details') ? 'active' : '' }}" href="{{route('user.sales_product_details')}}"><i class="bi bi-bag-check"></i>Sales Product</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('user/rent_product_details') ? 'active' : '' }}" href="{{route('user.rent_product_details')}}"><i class="bi bi-bag-check"></i>Rent Product</a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->is('user/add_product') ? 'active' : '' }}" href="{{route('user.add_product')}}"><i class="bi bi-plus-circle"></i>Add Product</a>
          </li>

        </ul>

        <ul class="navbar-nav ms-auto" style="font-size: 1.2rem">
          <li class="nav-item dropdown">

            <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">

                <img src="{{asset($data->profile)}}" alt=""  class="rounded-circle" width="30" height="30" onerror="this.src='{{ asset('assets/img/default_profile/profile.png')}}'"  style="border: 1px solid white">
              Welcome,{{$data->username}}

            </a>
            <ul class="dropdown-menu bg-dark dropdown-menu-light">
              <li><a class="dropdown-item text-primary" href="{{route('user.profile_form')}}"><i class="bi bi-person"></i>My Profile</a></li>
              <li><a class="dropdown-item text-danger" href="{{route('user/Logout')}}"><i class="bi bi-box-arrow-left"></i>Logout</a></li>

            </ul>
          </li>
        </ul>

        <div class="dropdown">
          <button class="btn btn-warning btn-sm dropdown-toggle" type="button" id="dropdownMenu2" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-bell"></i>Request
          </button>
          <ul class="dropdown-menu bg-dark" aria-labelledby="dropdownMenu2">
            <li><a class="dropdown-item text-primary" href="#" type="button">Your Request</a></li>
            <li><a class="dropdown-item text-warning" href="#" type="button">Received Request</a></li>

          </ul>
        </div>
      </div>


    </div>
  </nav> --}} --}}
