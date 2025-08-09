@extends('users.user')
@section('main')

{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}


<div class="container-fluid mb-4" >

    <div class="row">

        <nav class="my-3">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('user/user_form')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Sales Product Details</li>

          </ol>
        </nav>


    </div>
  </div>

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

      <div class="container">
        <table class="table">
            <thead>
              <tr>
                <th scope="col" class="text-success" style="font-size: 2rem">Posted Sale Products({{$count}})</th>


              </tr>
            </thead>
        </table>
    </div>

  <div class="container my-5" >
    @foreach($products_house as $house )


    <div class="card mb-3">
  
      <div class="row g-0">
  
  
        <div class="col-md-2 col-sm-2">
          <img src="{{asset($house->first_img)}}" style="height: 200px; width:100%" class="img-fluid rounded-start" alt="img">
        </div>
        <div class="col-md-8 col-sm-8">
          <div class="card-body">
            <h5 class="card-title">{{$house->method}}</h5>
            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
            <p class="card-text"><small class="text-muted">{{$house->category_type}}</small></p>
            <a href="{{route('user/delete_product',[$house->category_type,$house->id])}}" class="btn btn-danger"><i class="bi bi-trash-fill"></i>Delete</a>
              <a href="" class="btn btn-primary"><i class="bi bi-pencil-square"></i>Edit</a>
              <a href="" class="btn btn-secondary"><i class="bi bi-eye-fill"></i>View</a>
          </div>
        </div>
  
      </div>
    </div>
  
  
  {{-- @empty
  <center>
      <p class="text-danger" style="width: 50%">No items</p>
  </center> --}}
    @endforeach
  
    @foreach($products_vehicle as $vehicle )
  
  
    <div class="card mb-3">
  
      <div class="row g-0">
  
  
        <div class="col-md-2 col-sm-2">
          <img src="{{asset($vehicle->first_img)}}" style="height: 200px; width:100%" class="img-fluid rounded-start" alt="img">
        </div>
        <div class="col-md-8 col-sm-8">
          <div class="card-body">
            <h5 class="card-title">{{$vehicle->method}}</h5>
            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
            <p class="card-text"><small class="text-muted">{{$vehicle->category_type}}</small></p>
            <a href="{{route('user/delete_product',[$vehicle->category_type,$vehicle->id])}}" class="btn btn-danger"><i class="bi bi-trash-fill"></i>Delete</a>
              <a href="" class="btn btn-primary"><i class="bi bi-pencil-square"></i>Edit</a>
              <a href="" class="btn btn-secondary"><i class="bi bi-eye-fill"></i>View</a>
          </div>
        </div>
  
      </div>
    </div>
  
  
  {{-- @empty
  <center>
      <p class="text-danger" style="width: 50%">No items</p>
  </center> --}}
    @endforeach
  
  @if ($count==0)
  <center>
    <p class="text-danger" style="width: 50%">No items</p>
  </center>
  @endif
  



    </div>

@endsection
