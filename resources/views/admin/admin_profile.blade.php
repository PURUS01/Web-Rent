@extends('admin.admin')
@section('main')


@if(count($errors)>0)
<div class="alert alert-danger">

    @foreach ($errors->all() as $error)
      <div class="alert alert-danger"><strong>{{$error}}</strong></div>

    @endforeach

</div>
@endif
@if (Session::get('success'))
<div class="alert alert-success">
  <strong>{{Session::get('success')}}</strong>
</div>
@endif
@if (Session::get('fail'))
    <div class="alert alert-danger">
      <strong>{{Session::get('fail')}}</strong>
    </div>
    @endif

<div class="container mb-4" style="border-bottom: .5px solid gray;">
    <h2>Profile</h2>
    <div class="row">
      <div class="m-auto">
        <form enctype="multipart/form-data" method="POST" action="">
          @csrf

          <div class="mb-3 mt-4 text-center">
            <img src="" id="ShowImg" alt="profile" class="rounded-circle"  width="200" height="200" onerror="this.src='{{ asset('assets/img/default_profile/profile.png') }}'">
          </div>

          <div class="mb-3">
            <label for="formFile" class="form-label"></label>
            <input class="form-control" type="file" id="InpImg"  name="image" style="width:350px">
          </div>
            <button type="submit" class="btn btn-dark mb-3 mt-3"><i class="bi bi-image"></i>Upload image</button>
          <a href="" class="btn btn-danger">Remove Profile</a>

          </form>
      </div>




    </div>
  </div>



  <div class="container mb-4" style="border-bottom: .5px solid gray;">
      <h2>Personal Details</h2>
      <div class="row">
        <div class="col-sm-8">
          <form method="POST" action="">
            @csrf
              <div class="form-floating mb-3 mt-4">
                  <input type="name" class="form-control" id="floatingInput" name="username" value="{{$admin->admin_name}}">
                  <label for="floatingInput">Name</label>
                </div>
                <div class="form-floating mb-3 mt-4">
                  <input type="text" class="form-control" id="floatingInput" name="address" value="{{$admin->address}}">
                  <label for="floatingInput">Address</label>
                </div>
                <div class="form-floating mb-3 mt-4">
                  <input type="text" class="form-control" id="floatingInput" name="phone_number" value="{{$admin->phone_number}}">
                  <label for="floatingInput">Phone Number</label>
                </div>

                <div class="form-floating mb-3">
                  <input type="email" class="form-control" id="floatingInput" name="email" value="{{$admin->email}}" readonly>
                  <label for="floatingInput">Email address</label>
                </div>
              <button type="submit" class="btn btn-dark mb-3 mt-3">Save Changes</button>
            </form>
        </div>

      </div>
    </div>
    <div class="container mb-4">
      <h2>Change Password</h2>
      <div class="row">
        <div class="col-sm-8">
          <form method="POST" action="">
            @csrf
              <div class="form-floating mb-4 mt-4">
                  <input type="password" class="form-control" name="current_password" id="floatingInput"  placeholder="Password">
                  <label for="floatingPassword">Current Password</label>
                </div>
                <div class="form-floating mb-3">
                  <input type="password" class="form-control" name="password" id="floatingInput" placeholder="Password">
                  <label for="floatingPassword">New Password</label>
                </div>
                <div class="form-floating mb-3">
                  <input type="password" class="form-control" name="password_confirmation" id="floatingInput" placeholder="Password">
                  <label for="floatingPassword">Confirm Password</label>
                </div>
              <button type="submit" class="btn btn-dark mb-3 mt-3">Save Changes</button>
            </form>
        </div>

      </div>
    </div>



@endsection
