@extends('users.user')
@section('main')

{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}

<style>
   
        .col-4 a{
            text-decoration: none;
            
        
        }
        .col-4.active {
            
            border-bottom: 1px solid blue; 
            

        }
        
        .col-4 a:hover{
            color: blue;
        }
        
        
        .content {
            display: none; 
        }
        .content.active {
            display: block; 
        }
</style>

<div class="container-fluid mb-4" >

    <div class="row">
  
        <nav class="my-3">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('user/user_form')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Requests</li>
  
          </ol>
        </nav>
  
  
    </div>
  </div>


<div class="container-fluid">
    <div class="row text-center text-primary">
        <div class="col-4">
            <a href="#" class="link h6" data-target="all">All Request</a>
        </div>
        <div class="col-4">
            <a href="#" class="link h6" data-target="accept">Accepted Requests</a>
        </div>
        <div class="col-4">
            <a href="#" class="link h6" data-target="reject">Rejected Requests</a>
        </div>
    </div>
</div>


<div class="container text-center my-5">
    <div class="row">
        <div class="col-12 content active" id="all">
            <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                  <tr>
                    <th scope="col">Property_id</th>
                    <th scope="col">Property Name</th>
                    <th scope="col">Requester Name</th>
                    <th scope="col">Email address</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $request )
                        
                    
                  <tr>
                    {{-- <th scope="row">{{$request->property_id}}</th> --}}
                    <td>{{$request->property_id}}</td>
                    <td>
                        
                        {{-- <img src="" width="40" height="40" alt="img" class="rounded-circle mr-2" style="border: 1px solid black"> --}}
                       
                        {{$request->category_type}}({{$request->method_type}})</td>
                    <td>{{$request->name}}</td>
                    <td>{{$request->email}}</td>
                    <td>
                        <a href="" class="btn btn-outline-success btn-sm my-2">Accept</a>
                        <a href="" class="btn btn-outline-danger btn-sm my-2 mx-2">Reject</a>
                        <a href="" class="btn btn-outline-dark btn-sm my-2">View</a>
                    </td>
                  </tr>
                  @endforeach
                
                  
                </tbody>
              </table>
            </div>
        </div>
        <div class="col-12 content" id="accept">
            Accept content
        </div>
        <div class="col-12 content" id="reject">
            Reject content
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const links = document.querySelectorAll('.link');
        const contents = document.querySelectorAll('.content');
        
        links.forEach(link => {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                
                
                links.forEach(l => l.parentElement.classList.remove('active'));
                
                
                this.parentElement.classList.add('active');
                
                
                contents.forEach(content => content.classList.remove('active'));
                
                
                const targetId = this.getAttribute('data-target');
                document.getElementById(targetId).classList.add('active');

            });
        });
    });
</script>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>


  
@endsection