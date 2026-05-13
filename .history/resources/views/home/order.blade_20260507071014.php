<!DOCTYPE html>
<html>

<head>

    @include('home.css')

    <style>

        .div_center
        {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 60px;
        }

        table
        {
            border: 2px solid balck;
            text-align: center;
            width: 80px;
        }

        th
        {
            border: 2px solid skyblue;
            background-color: black;
            color: white;
            font-size: 19px;
            font-weight: bold;
            text-align: center;
        }

        td
        {
            border: 1px solid skyblue;
            padding: 10px;
        }
    </style>
</head>

<body>
  <div class="hero_area">
    <!-- header section strats -->
     @include('home.header')
    <!-- end header section -->

{{-- @if(session()->has('message'))
    <div class="alert alert-success text-center">
        {{ session()->get('message') }}
    </div>
@endif --}}


  <div class="div_center">
     <table>
        <tr>
            <th>Product Name</th>
            <th>Price</th>
            <th>Delivery Status</th>
            <th>Image</th>
        </tr>

        {{-- @foreach ($order as $ord)

            <tr>
                <td>{{ $ord->product->title }}</td>
                <td>{{ $ord->product->price }}</td>
                <td>{{ $ord->status }}</td>
                <td>
                    <img height="200" width="300" src="products/{{ $ord->product->image }}" alt="">
                </td>
            </tr>

        @endforeach --}}

        @foreach ($order as $order)

            <tr>
                <td>{{$ord->product->title }}</td>
                <td>abc</td>
                <td>abc</td>
                <td>abc</td>
            </tr>
        @endforeach


     </table>
  </div>



  <!-- info section -->

   @include('home.footer')

</body>

</html>
