
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Rental Web</title>
  <meta content="" name="description">
  <meta content="" name="keywords">



  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

  
  
  <!-- Template Main CSS File -->
  <link href="{{ url('css/style.css') }}" rel="stylesheet">

<style>

#container{

    /* border: 1px solid lightslategray; */
    /* border-radius:10px; */
    font-size: 6rem;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

#col-4 a{


color: gray;
    transition: .1s;

}
#col-4 a:hover{
    /* background: whitesmoke;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); */
    color: lightsalmon;

}

    #col-4 {
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}
#col-4 span{
    font-size: 1rem;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}

</style>
</head>

<body>

  @include('layouts.header')
   @section('main')
  <!-- ======= Hero Section ======= -->
<section id="hero">
  <div class="hero-container">
    <div id="heroCarousel" data-bs-interval="5000" class="carousel slide carousel-fade" data-bs-ride="carousel">

      <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>

      <div class="carousel-inner" role="listbox">

        <!-- Slide 1 -->
        <div class="carousel-item active" style="background-image: url(assets/img/slide/slide-4.jpg);">
          <div class="carousel-container">
            <div class="carousel-content">
              <h2 class="animate__animated animate__fadeInDown">Get Your Things</h2>
              <p class="animate__animated animate__fadeInUp">Find your next home sweet home among our diverse selection of rental properties.Start your rental journey today and find the perfect place to call your own, even if it's just for a little while.Experience hassle-free renting with our easy-to-use platform and dedicated support team.</p>
              <div>
                <a href="/Show" class="btn-get-started animate__animated animate__fadeInUp scrollto">Go To See</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item" style="background-image: url(assets/img/slide/slide-5.jpg);">
          <div class="carousel-container">
            <div class="carousel-content">
              <h2 class="animate__animated animate__fadeInDown">Buy And Renting</h2>
              <p class="animate__animated animate__fadeInUp">Browse our extensive collection of rentals to find the perfect property for your needs.Discover a wide range of rental options, from cozy apartments to spacious houses.From short-term rentals to long-term leases, we have the perfect property for every tenant.</p>
              <div>
                <a href="/Show" class="btn-get-started animate__animated animate__fadeInUp scrollto">Go To See</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item" style="background-image: url(assets/img/slide/slide-6.jpg);">
          <div class="carousel-container">
            <div class="carousel-content">
              <h2 class="animate__animated animate__fadeInDown">Register For Yours</h2>
              <p class="animate__animated animate__fadeInUp">Explore our listings and find the ideal rental property that suits your budget and lifestyle.Rent with confidence from our trusted platform, offering verified listings and secure transactions.Discover the convenience of renting with us, where finding your next home is just a click away.</p>
              <div>
                <a href="/Show" class="btn-get-started animate__animated animate__fadeInUp scrollto">Go To See</a>
              </div>
            </div>
          </div>
        </div>

      </div>

      <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
      </a>

      <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
        <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
      </a>

    </div>
  </div>
</section><!-- End Hero -->



<div class="container my-5" id="container">
    <div class="row my-5" >

<div class="col-4 my-3" id="col-4"><a href="{{ route('category', ['category' => 'house']) }}"><i class="bi bi-house"></i><span>House</span></a></div>
<div class="col-4" id="col-4"><a href="{{ route('category', ['category' => 'vehicle']) }}"><i class="bi bi-car-front"></i><span>Vehicle</span></a></div>
<div class="col-4" id="col-4"><a href=""><i class="bi bi-geo-alt"></i><span>Land</span></a></div>

    </div>

    <div class="row my-5">

        <div class="col-4 my-3" id="col-4"><a href=""><i class="bi bi-lamp"></i><span>Any others</span></a></div>
        {{-- <div class="col-4" id="col-4"><a href=""><i class="bi bi-box-seam"></i><span>Furnitures</span></a></div> --}}
        <div class="col-4" id="col-4"><a href=""><i class="bi bi-person-raised-hand"></i><span>Daily-Needs</span></a></div>

            </div>
</div>
   @show

@include('layouts.footer')

  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>


  <script src="{{url('js/main.js')}}"></script>
</body>
</html>



















