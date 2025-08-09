@extends('admin.admin')
@section('main')

<div class="container mt-5">
    <h2 class="text-danger my-3">Recent Users({{$count}})</h2>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead class="thead-dark">
          <tr>
            <th scope="col" class="text-success" style="font-size: 1.5rem">Id</th>
            <th scope="col" class="text-success" style="font-size: 1.5rem">Username</th>
            <th scope="col" class="text-success" style="font-size: 1.5rem">Email</th>
            {{-- <th scope="col" class="text-success" style="font-size: 1.5rem">Gender</th>
            <th scope="col" class="text-success" style="font-size: 1.5rem">Adress</th>
            <th scope="col" class="text-success" style="font-size: 1.5rem">Phone Number</th> --}}
            <th scope="col" class="text-success" style="font-size: 1.5rem">Profile</th>
            <th scope="col" class="text-success" style="font-size: 1.5rem">Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($users as $user )
            <tr>
                <td>{{$user->id}}</td>
                <td>{{$user->username}}</td>
                <td><a href="">{{$user->email}}</a></td>
                {{-- <td>{{$user->gender}}</td>
                <td>{{$user->address}}</td> --}}
                {{-- <td>{{$user->phone_number}}</td> --}}
                <td><img src="{{asset($user->profile)}}" class="rounded-circle" height="50" width="50" alt="profile"></td>
                <td><a href="" class="btn btn-dark btn-sm mx-2 my-2"><i class="bi bi-eye-fill"></i>View</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>



@endsection
