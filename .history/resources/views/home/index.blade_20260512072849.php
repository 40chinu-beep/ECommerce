<!DOCTYPE html>
<html>

<head>

    @include('home.css')
    <style>
        .img-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .box {
            /* height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        } */
    </style>
</head>

<body>
  <div class="hero_area">
    <!-- header section strats -->
     @include('home.header')
    <!-- end header section -->

@if(session()->has('message'))
    <div class="alert alert-success text-center">
        {{ session()->get('message') }}
    </div>
@endif

    <!-- slider section -->

    @include('home.slider')

    <!-- end slider section -->
  </div>
  <!-- end hero area -->

  <!-- shop section -->

    @include('home.product')

  <!-- end shop section -->



  <!-- info section -->

   @include('home.footer')

</body>

</html>
