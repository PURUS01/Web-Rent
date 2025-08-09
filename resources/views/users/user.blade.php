<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>user</title>
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">


 <!-- Google Fonts -->
 <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

 <!-- Vendor CSS Files -->
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
 <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
 <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
 <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
 <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
 <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
 <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
 <!-- Template Main CSS File -->
 <link href="{{ url('css/style.css') }}" rel="stylesheet">


  <style>


    #button{
      width: 100%;
    }
    .form-select,.form-control{
      border: 1px solid lightskyblue;
    }
.card{
  width:100%;
  border-radius:20px;
}
  </style>
  </head>
  <body>

    @include('layouts.header')
    @section('main')
    @if (Session::has('success'))
    <div class="alert alert-success alert-dismissible fade show"  role="alert">
        <strong>Hello {{$data->username}}</strong> {{Session::get('success')}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

{{-- <div class="container" style="margin-top: 10%">
    <table class="table">
        <thead>
          <tr>
            <th scope="col" class="text-primary" style="font-size: 2rem">Requests Details</th>
            <th scope="col" class="text-end"><a href="{{route('user.add_product')}}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i>Add Products</a></th>


          </tr>
        </thead>
    </table>
</div> --}}

<div class="container" style="margin-top: 10%">
  <div class="row justify-content-center text-center">
    <div class="col-6 d-flex justify-content-center">
      <div class="card border-success mb-3">
        <div class="card-header border-0 text-primary">All Requests</div>
        <div class="card-body text-primary">
          <h5 class="display-1 card-title">0</h5>
          <a href="{{route('user/requests_details')}}" class="text-primary"><i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>
    <div class="col-6 d-flex justify-content-center">
      <div class="card border-warning mb-3">
        <div class="card-header border-0 text-warning">Sent Requests</div>
        <div class="card-body text-warning">
          <h5 class="display-1 card-title">0</h5>
          <a href="{{route('user/sent_requests')}}" class="text-warning"><i class="bi bi-arrow-right"></i></a>
          
        </div>
      </div>
    </div>
    {{-- <div class="col-4 d-flex justify-content-center">
      <div class="card border-warning mb-3">
        <div class="card-header border-warning text-warning">Pending Requests</div>
        <div class="card-body text-warning">
          <h5 class="display-1 card-title">0</h5>
          <a href="#" class="text-warning"><i class="bi bi-arrow-right"></i></a>

        </div>
      </div>
    </div> --}}
  </div>
</div>


    @show
@include('layouts.footer')

    <script src="{{url('js/addProduct.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>


    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>


    <script src="{{url('js/main.js')}}"></script>
</body>
</html>
