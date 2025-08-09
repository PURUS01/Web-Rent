
<style>
.social a{
    color: blue;
    transition: .5s;
}

.social a:hover{
color: white;
}
</style>


<div class="container-fluid bg-dark">
    <footer class="text-center">
        <div class="container p-4 pb-0">
@if (Session::has('loginId') or Session::has('adminId') )
@else
            <section class="">
              <p class="d-flex justify-content-center align-items-center">
                <span class="me-3 text-light" style="font-size: 2rem;">Register for free</span>
                {{-- <button type="button" class="btn btn-outline-success">
                  SignUp!
                </button> --}}
                <a href="{{route('user/Register')}}" class="btn btn-outline-success">SignUp!</a>
              </p>
            </section>
            @endif
          </div>
<div class="social text-center" style="font-size: 1.2rem">
    <a href="" class=" mx-2"><i class="bi bi-facebook"></i></a>
    <a href="" class=" mx-2"><i class="bi bi-whatsapp"></i></a>
    <a href="" class=" mx-2"><i class="bi bi-envelope-at-fill"></i></a>
    <a href="" class=" mx-2"><i class="bi bi-twitter-x"></i></a>

</div>
          <hr class="text-light">
          <div class="text-center p-3 text-light">
            © 2024 Copyright:
            <a class="text-white" href="">rentspot.lk</a>
          </div>
    </footer>

</div>







