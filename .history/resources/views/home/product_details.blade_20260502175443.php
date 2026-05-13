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

        @foreach ($product as $pro)

            <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="box">
                <div class="img-box">
                    <img src="products/{{ $pro->image }}" alt="">
                </div>
                <div class="detail-box">
                    <h6>{{ $pro->title }}</h6>
                    <h6>Price
                    <span>${{ $pro->price }}</span>
                    </h6>
                </div>

                <div style="padding: 10px">
                    <a class="btn btn-danger" href="{{ url('product_details',$pro->id) }}">Detials</a>
                </div>
            </div>
            </div>

        @endforeach




      </div>
    </div>
  </section>



{{-- End Product Details section --}}

  <!-- end shop section -->






  <!-- info section -->

   @include('home.footer')

</body>

</html>
