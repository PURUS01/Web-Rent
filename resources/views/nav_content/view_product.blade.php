@extends('nav_content.index')
@section('products')
@section('main')

{{-- <div class="container">
    <nav class="navbar bg-dark fixed-bottom justify-content-center">
        <button type="button" class="btn btn-danger btn-lg btn-block mx-3">Call</button>
        <button type="button" class="btn btn-danger btn-lg btn-block">Call</button>
        <a href="" class="btn btn-warning btn-lg">Call</a>

      </nav>
</div> --}}

{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}
{{-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet"> --}}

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

<div class="container-fluid" style="margin-top: 10%">
    <div class="row">
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('category',[$product->category_type])}}">Category</a></li>
            <li class="breadcrumb-item active">{{$product->category_type}}_details</li>
          </ol>
        </nav>
    </div>
</div>



<div class="container mb-4">
  <form action="{{route('user/requested',[$product->category_type,$user->id,$product->id])}}" method="POST">
    @csrf
    
    <div class="row">
        <div class="col-md-8">
            <div id="carouselExampleFade" class="carousel slide carousel-fade my-5" data-bs-ride="carousel">
                <div class="carousel-inner">
                  <div class="carousel-item active">
                    <img src="{{asset($product->first_img)}}" class="d-block w-100" alt="...">
                  </div>
                  <div class="carousel-item">
                    <img src="{{asset($product->second_img)}}" class="d-block w-100" alt="...">
                  </div>
                  <div class="carousel-item">
                    <img src="{{asset($product->third_img)}}" class="d-block w-100" alt="...">
                  </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
        </div>

    </div>
    <dl class="row">
        <div class="row my-5">
            <div class="col-md-4" style=" border-bottom:1px solid whitesmoke;border-radius:8px;border-left:5px solid lightgreen;">
              @if ($product->category_type=='vehicle')
                <h1 class="my-4">{{$product->vehicle_type}}</h1>
                @elseif($product->category_type=='house')
                <h1 class="my-4">{{$product->category_type}}</h1>
                @endif

            </div>
        </div>

        <p class="text-muted">{{$product->method}}</p>
        <dt class="col-sm-3">Address</dt>
        <dd class="col-sm-9">{{$product->address}}</dd>

        <dt class="col-sm-3">Province</dt>
        <dd class="col-sm-9">{{$product->province}}</dd>

        <dt class="col-sm-3">City</dt>
        <dd class="col-sm-9">{{$product->city}}</dd>

        <dt class="col-sm-3 text-truncate">Rent Price</dt>
        <dd class="col-sm-9 text-success">{{$product->price}}</dd>

        <dt class="col-sm-3">Contact Number</dt>
        <dd class="col-sm-9">{{$product->contact_number}}</dd>

        <dt class="col-sm-3">Email</dt>
        <dd class="col-sm-9">
            <img src="{{asset($user->profile)}}" alt=""  class="rounded-circle" width="30" height="30" onerror="this.src='{{ asset('assets/img/default_profile/profile.png') }}'" style="border: 1px solid black">
            {{$user->email}}
        </dd>

        
        {{-- <dt class="col-sm-3">Further Details</dt>
        <dd class="col-sm-9">{{$product->further_details}}</dd> --}}
      </dl>
      <div class="row my-4">
        <div class="col-md-12">
          @if(Session::has('loginId'))
        @if ($data->id == $product->user_id)
          <a href="" class="btn btn-primary">product details</a>
          @elseif ($requestes==1)
          <button type="submit" class="btn btn-danger">Cancel Request</button>
          @else
          <button type="submit" class="btn btn-warning"><i class="bi bi-send"></i>Send request</button>
        @endif
        @else
        <button type="submit" class="btn btn-warning"><i class="bi bi-send"></i>Send request</button>
        @endif
      </div>
      </div>
      

      
    </form>
</div>




<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>

@endsection
