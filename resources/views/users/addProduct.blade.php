@extends('users.user')
@section('main')

{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}


<style>
  .custom-file-input {
    position: relative;
    width: 100px;
  }
  
  .custom-file-input input[type="file"] {
    width: 100%;
    height: 100%;
    opacity: 0;
    position: absolute;
    top: 0;
    left: 0;
    cursor: pointer;
  }
  
  .custom-file-label {
    display: inline-block;
    width: 100%;
    padding: 8px 0;
    background-color: black;
    color: white;
    border-radius: 4px;
    cursor: pointer;
    transition: .2s;
    text-align: center;
}

.custom-file-label:hover {
    background-color: darkgray;
}
  
  .custom-file-input input[type="file"]:focus + label {
    outline: 2px solid #0056b3;
    
  }
  
  .custom-file-input .is-invalid {
    border-color: #dc3545;
  }
  .form-select,.form-control{
    border-top: none;
  border-right: none;
  border-left: none;
  border-bottom-color: black;
  
  }
  .file-name{
    width: 30%;
  }
</style>


<div class="container-fluid mb-4" >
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


    <div class="row">

        <nav class="my-3">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('user/user_form')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Add Product</li>
          </ol>
        </nav>
    </div>
  </div>


<div class="container" >
  <div class="row my-5">
    <div class="col-md-4" style="border-bottom:1px solid whitesmoke;border-radius:8px;border-left:5px solid lightgreen;">
      <h3>Fill Your Property Details</h3>

    </div>
  </div>
    <div class="row">
        <div class=" m-auto">
            <form action="{{route('user.add_products',[$data->id])}}" method="POST" enctype="multipart/form-data">
                @csrf
                {{-- product for --}}
                <div class="row">
                  <div class="col-md-3">
                    <div class="form-floating my-4">
                      <select class="form-select @if($errors->has('method')){{'is-invalid'}} @endif" id="method"  name="method">
                     <option>Choose type</option>
                     <option value="rent">For Rent</option>
                     <option value="sale">For Sale</option>

                      </select>
                      <label for="floatingSelect">Method</label>
                    </div>
                  </div>
                </div>
                {{-- categerory type and address --}}
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-floating my-4" >
                      <select class="form-select @if($errors->has('category')){{'is-invalid'}} @endif" id="category"  name="category">
                     <option selected>Select the category</option>
                     <option value="house" {{ old('category') == 'house' ? 'selected' : '' }}>House</option>
                     <option value="vehicle" {{ old('category') == 'vehicle' ? 'selected' : '' }}>Vehicle</option>
                     {{-- <option value="furniture" {{ old('category') == 'furniture' ? 'selected' : '' }}>Furniture</option> --}}
                     <option value="land" {{ old('category') == 'land' ? 'selected' : '' }}>Lands</option>
                     <option value="daily-needs" {{ old('category') == 'daily-needs' ? 'selected' : '' }}>Daily Needs</option>
                     <option value="any-others" {{ old('category') == 'any-others' ? 'selected' : '' }}>Any Other Items</option>

                      </select>
                      <label for="floatingSelect">Category</label>
                    </div>
                  </div>
                  {{-- vehicle type --}}
                  <div class="col-md-4">
                <div class="form-floating my-4" id="vehicle-div">
                  <select class="form-select @if($errors->has('vehicle-type')){{'is-invalid'}} @endif" name="vehicle-type" id="vehicle-type">
                 <option>Select the type</option>
                 <option value="car" {{ old('vehicle-type') == 'car' ? 'selected' : '' }}>Car</option>
                 <option value="van"  {{ old('vehicle-type') == 'van' ? 'selected' : '' }}>Van</option>
                 <option value="motor-bike"  {{ old('vehicle-type') == 'motor-bike' ? 'selected' : '' }}>Motor Bike</option>
                 <option value="cycle"  {{ old('vehicle-type') == 'cycle' ? 'selected' : '' }}>Cycle</option>
                 <option value="others"  {{ old('vehicle-type') == 'others' ? 'selected' : '' }}>Other Vehicle</option>

                  </select>
                  <label for="floatingSelect">Vehicle</label>
                </div>
                  </div>
                </div>


                  {{-- province and city --}}
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-floating my-4">
                    <select class="form-select @if($errors->has('province')){{'is-invalid'}} @endif"  id="province" name="province">
                   <option>Select the province</option>
                   <option value="northern"  {{ old('province') == 'northern' ? 'selected' : '' }}>Northern Province</option>
                      <option value="north-western" {{ old('province') == 'north-western' ? 'selected' : '' }}>North Western Province</option>
                      <option value="north-central" {{ old('province') == 'north-central' ? 'selected' : '' }}>North Central Province</option>
                      <option value="central" {{ old('province') == 'central' ? 'selected' : '' }}>Central Province</option>
                      <option value="western" {{ old('province') == 'western' ? 'selected' : '' }}>Western Province</option>
                      <option value="eastern" {{ old('province') == 'eastern' ? 'selected' : '' }}>Eastern Province</option>
                      <option value="sabragamuwa" {{ old('province') == 'sabragamuwa' ? 'selected' : '' }}>Sabragamuwa Province</option>
                      <option value="southern" {{ old('province') == 'southern' ? 'selected' : '' }}>Southern Province</option>
                      <option value="uva" {{ old('province') == 'uva' ? 'selected' : '' }}>Uva Province</option>

                    </select>
                    <label for="floatingSelect">Province</label>
                  </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-floating my-4">
                    <select class="form-select @if($errors->has('city')){{'is-invalid'}} @endif" id="city"  name="city">
                   <option>Select the city</option>
                    </select>
                    <label for="floatingSelect">City</label>
                  </div>
                    </div>
                  </div>

                {{-- address --}}
                <div class="row">
                  <div class="col-md-8">
                    <div class="form-floating my-4" id="addressfield">
                      <input type="text" class="form-control @if($errors->has('address')){{'is-invalid'}} @endif" value="{{old('address')}}" name="address" placeholder="Address" id="address" style="width: 75%" >
                      <label for="floatingInputValue">Address</label>
                    </div>

                  </div>
                </div>

                  {{-- any-other-items --}}
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-floating my-4" id="party-div">
                        {{-- <select class="form-select @if($errors->has('')){{'is-invalid'}} @endif" >
                       <option selected>Select the items</option>
                       <option >1</option>
                       <option >2</option>
                       <option >3</option>
                       <option >4</option>
                       <option >5</option> --}}
                      <input type="text" class="form-control @if($errors->has('any_others')){{'is-invalid'}} @endif" value="{{old('any_others')}}" name="any_others" placeholder="Any Other Items" id="any_others" style="width: 75%" >


                        </select>
                        <label for="floatingSelect">Property Type Name</label>
                      </div>
                    </div>
                  </div>

                  {{-- rooms --}}
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-floating my-4" id="room-div">
                    <input type="number" class="form-control @if($errors->has('rooms')){{'is-invalid'}} @endif" value="{{old('rooms')}}" name="rooms" placeholder=" " id="rooms" >
                    <label for="floatingInputValue">Available Rooms</label>
                </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-floating my-4" id="bath-div">
                    <input type="number" class="form-control @if($errors->has('bath')){{'is-invalid'}} @endif" value="{{old('bath')}}" name="bath" placeholder="" id="bathrooms" >
                    <label for="floatingInputValue">Bathrooms</label>
                </div>
                    </div>
                  </div>

                   {{-- daily needs rent for --}}
                   <div class="row">
                    <div class="col-md-4">
                      <div class="form-floating my-4" id="rent-type">
                        <select class="form-select @if($errors->has('cost-type')){{'is-invalid'}} @endif"  name="cost-type">
                       <option selected>Select Cost Type</option>
                       <option value="per-day" {{ old('cost-type') == 'per-day' ? 'selected' : '' }}>Per Day</option>
                       <option value="per-hour"  {{ old('cost-type') == 'per-hour' ? 'selected' : '' }}>Per Hour</option>
                        </select>
                        <label for="floatingSelect">Rent for</label>
                      </div>
                    </div>
                   </div>


                  {{-- land square --}}
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-floating my-4" id="land-div">
                        <input type="number" class="form-control @if($errors->has('land')){{'is-invalid'}} @endif" value="{{old('land')}}" name="land" placeholder="Square feet" id="land">
                        <label for="floatingInputValue">Land Square feet</label>
                    </div>
                    </div>
                  </div>



                {{-- contact number and price--}}
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-floating my-4">
                      <input type="text" class="form-control @if($errors->has('contact')){{'is-invalid'}} @endif" value="{{old('contact')}}" name="contact" placeholder="Contact Number" id="contact">
                      <label for="floatingInputValue">Contact Number</label>
                  </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-floating my-4">
                      <input type="number" class="form-control @if($errors->has('price')){{'is-invalid'}} @endif" value="{{old('price')}}" name="price" placeholder="Price" id="price">
                      <label for="floatingInputValue">Amount</label>
                    </div>
                  </div>
                </div>

                {{-- further details --}}
                <div class="row">
                  <div class="col-md-10">
                    <div class="form-floating my-4">
                      <textarea class="form-control @if($errors->has('further')){{'is-invalid'}} @endif" name="further" value="{{old('further')}}" id="floatingTextarea2" placeholder="" style="height: 150px"></textarea>
                      <label for="floatingTextarea2">Further Details...</label>
                  </div>
                  </div>
                </div>

                <hr>
                <div class="row my-5">
                  <div class="col-md-4" style="border-bottom:1px solid whitesmoke;border-radius:8px;border-left:5px solid lightgreen;">
                    <h3>Upload Images</h3>

                  </div>
                </div>

                <div class="row my-4">
                  {{-- first image --}}
                  <div class="col-md-4">
                    <img src="" id="showFirst" class="my-2 mx-1" onerror="this.src='{{ asset('assets/img/default_profile/add.png') }}'" alt="..."  style="border:2px dotted black; width:250px; height:200px">
                    <div class="custom-file-input @if($errors->has('firstImg')){{'is-invalid'}} @endif">
                    <input type="file" name="firstImg" id="inpFirst" class="btn btn-dark file-name">

                    <label for="inpFirst" class="custom-file-label">Upload</label>

                    </div>

                  </div>
                  {{-- second image --}}
                  <div class="col-md-4">
                    <img src="" id="showSecond" class="my-2 mx-1" onerror="this.src='{{ asset('assets/img/default_profile/add.png') }}'" alt="..."  style="border:2px dotted black; width:250px; height:200px">
                    <div class="custom-file-input @if($errors->has('secondImg')){{'is-invalid'}} @endif">
                    <input type="file" name="secondImg" id="inpSecond" class="btn btn-dark file-name">

                      <label for="inpSecond">Upload</label>
                    </div>

                  </div>
                  {{-- third image --}}
                  <div class="col-md-4">
                    <img src="" id="showThird" class="my-2 mx-1" onerror="this.src='{{ asset('assets/img/default_profile/add.png') }}'" alt="..."  style="border:2px dotted black; width:250px; height:200px">
                    <div class="custom-file-input @if($errors->has('firstImg')){{'is-invalid'}} @endif">
                      <input type="file" name="thirdImg" id="inpThird" class="btn btn-dark file-name">
                      <label for="inpThird">Upload</label>
                    </div>
                    
                    
                  </div>

                </div>

                <div class="row my-5">
                  <div class="col-md-12">
                <button class="btn btn-success mb-2" type="submit" id="button">Add Product</button>
                    
                  </div>
                  {{-- <div class="col-md-4">
                    <button type="reset" class="btn btn-danger">Reset</button>
                  </div> --}}
                </div>
            </form>
        </div>
    </div>
</div>







<script src="{{url('js/addProduct.js')}}"></script>
<script type="text/javascript">

  inpFirst.onchange= evt=>
  {
    const[file]=inpFirst.files
    if(file){
      showFirst.src=URL.createObjectURL(file)
    }
  }

  inpSecond.onchange= evt=>
  {
    const[file]=inpSecond.files
    if(file){
      showSecond.src=URL.createObjectURL(file)
    }
  }

  inpThird.onchange= evt=>
  {
    const[file]=inpThird.files
    if(file){
      showThird.src=URL.createObjectURL(file)
    }
  }



  </script>


@endsection
