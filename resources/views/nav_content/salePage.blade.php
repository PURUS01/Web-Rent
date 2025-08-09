@extends('nav_content.index')
@section('products')
@section('main')



<div class="container mb-4" style="margin-top: 10%;">
    <div class="row gy-4">
<!-----house sale----->
      @foreach($houses as $product )

      <div class="col-12 col-md-4" style="border-radius:10px">
        <div class="card h-100">
          <img class="card-img-top" src="{{asset($product->first_img)}}" alt="Image" height="300px" width="150px">
          <div class="card-body">
        <h5 class="card-title">House</h5>
      <p class=""><small>Rooms <span class="font-weight-bold">{{$product->rooms}}</span>  Bathrooms <span class="font-weight-bold">{{$product->bathrooms}}</span></small></p>

        <a href="{{route('product/view_product',[$product->category_type,$product->id])}}" class="btn btn-outline-dark btn-block"><i class="bi bi-arrow-right"></i></a>
    </div>
    </div>
  </div>
   @endforeach

   <!-----vehicle sale----->
      @foreach($vehicles as $product )

      <div class="col-12 col-md-4" style="border-radius:10px">
        <div class="card h-100">
          <img class="card-img-top" src="{{asset($product->first_img)}}" alt="Image" height="300px" width="150px">
          <div class="card-body">
        <h5 class="card-title">Vehicle</h5>
            

        <a href="{{route('product/view_product',[$product->category_type,$product->id])}}" class="btn btn-outline-dark btn-block"><i class="bi bi-arrow-right"></i></a>
    </div>
    </div>
  </div>
 @endforeach

    </div>
  </div>
@endsection
