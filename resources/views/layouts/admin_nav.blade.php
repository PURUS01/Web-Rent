<div class="container">
    <nav class="navbar justify-content-center">

  <h2><a href="/" class="text-dark"><span class="text-dark"><span class="h1">R</span>ent</span><span style="color: red"><span class="h1">S</span>pot</span></a></h2>

  </nav>
  </div>


<nav class="navbar sticky-top navbar-dark bg-dark">
    <div class="container">
        <a class="btn btn-dark" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
            <i class="bi bi-list"></i>
          </a>
      <a class="navbar-brand h1">Welcome,{{$admin->username}}</a>
      <form class="d-flex">

        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </nav>
  @if(session('success'))
  <div class="alert alert-success">
      {{$admin->username." ".session('success')}}
  </div>
  @endif
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasExampleLabel"><i class="bi bi-person-fill-gear"></i>Admin Dashboard</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="mb-4">
        <a href="/" class="text-secondary fs-5" id="homeWeb" style="color: blue; text-decoration: none;"><i class="bi bi-house-fill"></i><i class="bi bi-chevron-double-left"></i></a>


    </div>
    <div class="offcanvas-body">
      <div>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
              <a class="nav-link {{ request()->is('admin/admin_form') ? 'active bg-dark text-light' : '' }}" href="{{route('admin/admin_form')}}"><i class="bi bi-house-door"></i>Home Page</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->is('admin/user_details') ? 'active bg-dark text-light' : '' }}" href="{{route('admin/user_details')}}"><i class="bi bi-people"></i>View Users</a>
            </li>

            <li class="nav-item">
              <a class="nav-link {{ request()->is('admin/add_admin') ? 'active bg-dark text-light' : '' }}" href="{{route('admin/add_admin')}}"><i class="bi bi-person-plus"></i>Add Admin</a>
            </li>

          </ul>
      </div>

    </div>
    <hr>
    <div class="offcanvas-footer">
      <div class="btn-group dropup">
        <button type="button" class="btn btn-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="" alt="" height="30" width="30" class="rounded-circle" onerror="this.src='{{ asset('assets/img/default_profile/profile.png') }}'">
        {{$admin->username}}

        </button>
        <ul class="dropdown-menu bg-dark">
          <li><a class="dropdown-item text-primary" href="{{route('admin/profile_form')}}"><i class="bi bi-person"></i>Profile</a></li>
          <li><a class="dropdown-item text-danger" href="{{route('user/Logout')}}"><i class="bi bi-box-arrow-left"></i>Logout</a></li>

        </ul>
      </div>
    </div>
</div>

