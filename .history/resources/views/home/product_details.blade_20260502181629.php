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

  </div>
  <!-- end header area -->

  <!-- shop section -->

{{-- Product Details section --}}


  <section class="shop_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Latest Products
        </h2>
      </div>
      <div class="row">

        {{-- <div class="col-md-10">
            <div class="box">
                <div class="img-box">
                    <img width="400" src="/products/{{ $data->image }}" alt="">
                </div>


                <div class="detail-box">
                    <h6>{{ $data->title }}</h6>
                    <h6>Price
                    <span>${{ $data->price }}</span>
                    </h6>
                </div>

            </div>
        </div> --}}
<div class="col-md-10">
  <div class="box">

    <div class="img-box" style="width:100%; height:250px; overflow:hidden;">
      <img src="/products/{{ $data->image }}" alt="" style="width:100%; height:100%; object-fit:contain;">
    </div>

    <div class="detail-box"  style="padding: 15px;">
      <h6>{{ $data->title }}</h6>
      <h6>Price
        <span>${{ $data->price }}</span>
      </h6>
    </div>

    <div class="detail-box" style="padding: 15px;">
      <h6>Category : {{ $data->category }}</h6>
      <h6>Available Quantity :
        <span>{{ $data->quantity }}</span>
      </h6>
    </div>
    
    <div class="detail-box" style="padding: 15px;">
      <h6>Category : {{ $data->category }}</h6>
      <h6>Available Quantity :
        <span>{{ $data->quantity }}</span>
      </h6>
    </div>


  </div>
</div>

      </div>
    </div>
  </section>



{{-- End Product Details section --}}

  <!-- end shop section -->






  <!-- info section -->

   @include('home.footer')

</body>

</html>
