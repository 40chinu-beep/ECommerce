<header class="header_section">
  <nav class="navbar navbar-expand-lg custom_nav-container ">

    <!-- User Details Start -->
    
    @if (Route::has('login'))

      @auth

        <div style="color:white; margin-right:30px; font-size:14px;">
          <div>
            <strong>Name :</strong> {{ Auth::user()->name }}
          </div>

          <div>
            <strong>Email :</strong> {{ Auth::user()->email }}
          </div>
        </div>

      @endauth

    @endif

    <!-- User Details End -->


    <a class="navbar-brand" href="index.html">
      <span>
        Giftos
      </span>
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class=""></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">

      <ul class="navbar-nav">
        <li class="nav-item active">
          <a class="nav-link" href="{{ url('/') }}">
            Home
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ url('shop') }}">
            Shop
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ url('why') }}">
            Why Us
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ url('testimonial') }}">
            Testimonial
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ url('contact') }}">
            Contact Us
          </a>
        </li>
      </ul>

      <div class="user_option">

        @if (Route::has('login'))

          @auth

            <a href="{{ url('myorders') }}" style="margin-right:15px;">
              My Orders
            </a>

            <a href="{{ url('mycart') }}" style="margin-right:15px;">
              <i class="fa fa-shopping-bag" aria-hidden="true"></i>
              [{{ $count }}]
            </a>

            <form style="padding: 15px" method="POST" action="{{ route('logout') }}">
              @csrf

              <input class="btn btn-success" type="submit" value="Logout">
            </form>

          @else

            <a href="{{ url('/login') }}">
              <i class="fa fa-user" aria-hidden="true"></i>
              <span>Login</span>
            </a>

            <a href="{{ url('/register') }}">
              <i class="fa fa-vcard" aria-hidden="true"></i>
              <span>Register</span>
            </a>

          @endauth

        @endif

      </div>

    </div>
  </nav>
</header>
