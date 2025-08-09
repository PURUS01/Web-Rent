@extends('nav_content.index')
@section('products')
@section('main')
{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}




<div class="container mb-4" style="margin-top: 10%;">
  <div class="row gy-4">

    <!-----house rent----->
    @foreach($house as $product )

    <div class="col-12 col-md-4" style="border-radius:10px">
      <div class="card">
        <img class="card-img-top" src="{{asset($product->first_img)}}" alt="Image" height="200px" width="150px">
        <div class="card-body">
      <h5 class="card-title text-muted">{{$product->category_type}}</h5>

      <p class=""><small>Rooms <span class="font-weight-bold">{{$product->rooms}}</span>  Bathrooms <span class="font-weight-bold">{{$product->bathrooms}}</span></small></p>
      
      <a href="{{route('product/view_product',[$product->category_type,$product->id])}}" class="btn btn-outline-dark btn-block" ><i class="bi bi-arrow-right"></i></a>
  </div>
</div>

    </div>
@endforeach

<!-----vehicle rent----->
    @foreach($vehicle as $product )

    <div class="col-12 col-md-4" style="border-radius:10px">
      <div class="card">
        <img class="card-img-top" src="{{asset($product->first_img)}}" alt="Image" height="200px" width="150px">
        <div class="card-body">
      <h5 class="card-title text-muted">{{$product->category_type}}</h5>

      <a href="{{route('product/view_product',[$product->category_type,$product->id])}}" class="btn btn-outline-dark btn-block" ><i class="bi bi-arrow-right"></i></a>
  </div>
</div>

    </div>
    @endforeach
  </div>
</div>

@if ($count==0)
  <center>
    <p class="text-danger" style="width: 50%">No items</p>
  </center>
  @endif
  


@endsection
