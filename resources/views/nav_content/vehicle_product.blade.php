@extends('nav_content.index')
@section('products')
@section('main')





<div class="container mb-4" style="margin-top: 10%;">
  <div class="row gy-4">

    @forelse($vehicles as $vehicle )


    <div class="col-12 col-md-4" style="border-radius:10px">
      <div class="card">
        <img class="card-img-top" src="{{asset($vehicle->first_img)}}" alt="Image" height="200px" width="150px">
        <div class="card-body">
      <h5 class="card-title text-muted">{{$vehicle->category_type}}</h5>
      <p class=""><small>Rooms <span class="font-weight-bold">{{$vehicle->vehicle_type}}</span>  Bathrooms </small></p>

      <a href="{{route('product/view_product',[$vehicle->category_type,$vehicle->id])}}" class="btn btn-outline-dark btn-block" ><i class="bi bi-arrow-right"></i></a>
  </div>
</div>

    </div>
    @empty
    <center>
      <p class="text-danger" style="width: 50%">No items</p>
</center>
    @endforelse


  </div>
</div>


@endsection
