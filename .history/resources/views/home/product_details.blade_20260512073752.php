<div class="col-md-12">
  <div class="product-details-box">

    <div class="row">

      <!-- LEFT: IMAGE -->
      <div class="col-md-6">
        <div class="img-box">
          <img src="/products/{{ $data->image }}" alt="">
        </div>
      </div>

      <!-- RIGHT: DETAILS -->
      <div class="col-md-6">
        <div class="details-content">

          <h3>{{ $data->title }}</h3>

          <h4 class="price">₹{{ $data->price }}</h4>

          <p class="category">
            Category: <strong>{{ $data->category }}</strong>
          </p>

          <p class="stock">
            Available: <strong>{{ $data->quantity }}</strong>
          </p>

          <p class="desc">
            {{ $data->description }}
          </p>

          <a class="btn btn-primary add-cart-btn"
             href="{{ url('add_cart',$data->id) }}">
             Add to Cart
          </a>

        </div>
      </div>

    </div>

  </div>
</div>
