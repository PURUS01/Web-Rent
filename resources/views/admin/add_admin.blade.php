@extends('admin.admin')
@section('main')

<div class="container mt-5">
<div class="row">

<form>
    <div class="col-6">
    <div class="mb-3">
      <label for="exampleInputEmail1" class="form-label">Email address</label>
      <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">

    </div>
</div>
<div class="col-6">
    <div class="mb-3">
      <label for="exampleInputPassword1" class="form-label">Password</label>
      <input type="password" class="form-control" id="exampleInputPassword1">
    </div>
</div>

<div class="col-5">
    <button type="submit" class="btn btn-primary">Submit</button>
</div>
  </form>
</div>
</div>
@endsection
