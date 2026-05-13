<!DOCTYPE html>
<html>

<head>

    @include('home.css')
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

@foreach ($cart as $carts)
    {{ $carts->user_id }}
    <h1>{{ $cart->product_id }}</h1>
@endforeach






  <!-- info section -->

   @include('home.footer')

</body>

</html>
