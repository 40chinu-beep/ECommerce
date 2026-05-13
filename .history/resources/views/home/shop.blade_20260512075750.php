<body>
  <div class="hero_area">
    @include('home.header')

    @if(session()->has('message'))
        <div class="alert alert-success text-center">
            {{ session()->get('message') }}
        </div>
    @endif
  </div>

  @include('home.product')

  {{-- ✅ YE ADD KARNA HAI --}}
  @include('home.footer')

</body>
