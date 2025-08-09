@extends('login.login')
@section('register')
@section('main')


<section>
    <div class="container pt-5">
      <div class="row">
        <div class="col col-sm-6 col-md-6 m-auto">
          <div class="card mx-auto shadow p-3 mb-5 bg-body rounded" style="border: 2px solid rgb(198, 234, 255); border-radius: 10px;width: 90%;">
            <div class="card-body">
             
              <form action="{{route('user.register')}}" method="post">
              @csrf
                <div class="image text-center" style="font-size: 5rem;color: blue;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                
                <div class="heading mb-5">
                  <h1 class="text-center">Create Account</h1>
                </div>
                @if (Session::has('success'))
                <div class="alert alert-success">{{Session::get('success')}}</div>   
                @endif

                @if (Session::has('failed'))
                <div class="alert alert-danger">{{Session::get('failed')}}</div>   
                @endif
                <div class="form-floating mb-3">
                  
                    <input type="text" name="username" value="{{old('username')}}" class="form-control" id="floatingInput" placeholder="Username" style="border-radius: 20px;">
                    <label for="floatingInput">Username</label>
                    <span class="text-danger">@error('username') {{$message}} @enderror</span>

                  </div>
                  <div class="form-floating mb-3">
                    <input type="text" name="address" value="{{old('address')}}" class="form-control" id="floatingInput" placeholder="Address" style="border-radius: 20px;">
                    <label for="floatingInput">Address</label>
                    <span class="text-danger">@error('address') {{$message}} @enderror</span>

                  </div>
                  <div class="form-floating mb-3">
                    <input type="text" name="phone_number" value="{{old('phone_number')}}" class="form-control" id="floatingInput" placeholder="Phone NO" style="border-radius: 20px;">
                    <label for="floatingInput">Phone Number</label>
                    <span class="text-danger">@error('phone_number') {{$message}} @enderror</span>

                  </div>
                  
                  {{-- <div class="form">
                  <select name="place" class="form-select form-select-md mb-3" aria-placeholder="Place" aria-label=".form-select-lg example" style="border-radius: 20px;height: 3.5rem; width:50%;">
                    <option selected>Select Your Place...</option>
                    <option value="Jaffna">Jaffna</option>
                    <option value="Kandy">Kandy</option>
                    <option value="Colombo">Colombo</option>
                    <option value="Vavuniya">Vavuniya</option>
                  </select>
                </div> --}}
                <div class="form mb-3">
                <select name="gender" class="form-select" aria-label="Gender" style="border-radius: 20px;height: 3.5rem; width:40%;">
                    <option selected>Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    
                  </select>
                  {{-- <span class="text-danger">@error('gender') {{$message}} @enderror</span> --}}

                </div>
                  <div class="form-floating mb-3">
                    <input type="email" name="email" value="{{old('email')}}" class="form-control" id="floatingInput" placeholder="name@example.com" style="border-radius: 20px;">
                    <label for="floatingInput">Email address</label>
                    <span class="text-danger">@error('email') {{$message}} @enderror</span>

                  </div>
                
                
                  <div class="form-floating mb-3">
                    <input type="password" name="password" value="{{old('password')}}" class="form-control" id="floatingPassword" placeholder="Password" style="border-radius: 20px;">
                    <label for="floatingPassword">Password</label>
                    <span class="text-danger">@error('password') {{$message}} @enderror</span>

                  </div>
                  <div class="form-floating mb-5">
                    <input type="password" name="password_confirmation" value="{{old('password_confirmation')}}" class="form-control" id="floatingPassword" placeholder="Confirm Password" style="border-radius: 20px;">
                    <label for="floatingPassword">Confirm Password</label>
                    {{-- <span class="text-danger">@error('password_confirmation') {{$message}} @enderror</span> --}}

                  </div>
                
                <div class="text-center mb-4 ">
                <input type="submit" value="Create Account" class="btn btn-outline-dark text-center" style="width: 40%; border-radius: 20px;font-size: 1rem;">
                </div>
              <div class="text-center">
                <p class="text-muted">Already have an account?<a href="{{route('user/Login')}}" class="link-underline-dark">Login</a></p>
              </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
   </section>

@endsection