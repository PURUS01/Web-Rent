<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','login')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">
</head>
<body class="bg-dark">
    <a href="/" class="text-light btn-sm fixed-top" style="font-size:1.5rem"><i class="bi bi-arrow-left-short"></i></a>


@section('main')


   
   <section>
    <div class="container pt-5">
      <div class="row">
        <div class="col col-sm-12 col-md-6 m-auto">
          <div class="card mx-auto shadow p-3 mb-5 bg-body rounded" style="border: 2px solid rgb(198, 234, 255); border-radius: 10px;width: 80%; height:50%">
            <div class="card-body">
              <form method="post" action="{{route('user.login')}}" >
                @csrf
                <div class="image text-center" style="font-size: 5rem;color: blue;">
                  <i class="bi bi-person-circle"></i>
                </div>
                
                <div class="heading mb-3">
                  <h1 class="text-center">Login</h1>
                </div>
                @if (Session::has('fail'))
                <div class="alert alert-danger">{{Session::get('fail')}}</div>   
                @endif
                @if (Session::has('success'))
                <div class="alert alert-success">{{Session::get('success')}}</div>   
                @endif
                
                <div class="mb-4">
                  <div class="form-floating mb-3">
                    <input type="email" value="{{old('email')}}" name="email" class="form-control @if($errors->has('email')){{'is-invalid'}} @endif" name="email" id="floatingInput" placeholder="name@example.com" style="border-radius: 20px;">
                    <label for="floatingInput">Email address</label>
                    <span class="text-danger">@error('email') {{$message}} @enderror</span>
                  </div>
                </div>
                <div class="mb-3">
                  <div class="form-floating">
                    <input type="password" name="password" class="form-control  @if($errors->has('password')){{'is-invalid'}} @endif" name="password" id="password" placeholder="Password" style="border-radius: 20px;">
                    <label for="floatingPassword">Password</label>
                    <span class="text-danger">@error('password') {{$message}} @enderror</span>

                  </div>
                </div>
                <div class="d-flex justify-content-between mb-4 form-check">
                  <input type="checkbox" class="form-check-input" id="Show" onclick="showPassword()">
                  <label class="form-check-label" for="show">Show Password</label>
                  <a href="{{route('user/forgot_password')}}" class="link link-underline-dark">forgot password?</a>
                </div>
                <div class="text-center mb-4 ">
                <button type="submit" class="btn btn-outline-dark text-center" style="width: 30%; border-radius: 20px;font-size: 1rem;">Login</button>
                </div>
              <div class="text-center">
                <p class="text-muted">Don't have an account?<a href="{{route('user/Register')}}" class="link-underline-dark">Create account</a></p>
              </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
   </section>

@show


   <script>
    function showPassword() {
  var x = document.getElementById("password");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}

   </script>
   

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
      <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>
</body>
</html>