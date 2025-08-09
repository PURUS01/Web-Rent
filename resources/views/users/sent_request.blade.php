@extends('users.user')
@section('main')

{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}


<div class="container my-5">
  <div class="table-responsive">
    <table class="table table-hover">
        <thead>
          <tr>
            <th scope="col">Property</th>
            {{-- <th scope="col">Owner Name</th>
            <th scope="col">Email Address</th> --}}
            <th scope="col">Response</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($sent as $sent )
           
            
          <tr>
            <th scope="row">{{$sent->category_type}}({{$sent->method_type}})</th>   
            
            <td>
                @if ($sent->response=='pending')
                <span class="badge rounded-pill bg-warning text-dark">Pending</span>
                @elseif ($sent->response=='accepted')
                <span class="badge badge-pill badge-success text-success">Accepted</span>
                @else
                <span class="badge badge-pill badge-danger text-danger">Rejected</span>
                @endif</td>
            
            <td>
                <a href="{{route('product/view_product',[$sent->category_type,$sent->property_id])}}" class="btn btn-primary btn-sm">View</a>
                
                
            </td>
          </tr>
          
          @endforeach
        </tbody>
      </table>
    </div>
</div>

@endsection