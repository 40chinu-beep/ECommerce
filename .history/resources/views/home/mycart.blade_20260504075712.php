<!DOCTYPE html>
<html>

<head>

    @include('home.css')

    <style>

        .div_deg
        {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 60px;
        }

        table
        {
            border: 2px solid black;
            text-align: center;
            width: 800px;
        }

        th
        {
            border: 2px solid black;
            text-align: center;
            color: white;
            font: 20px;
            font-weight: bold;
            background: black
        }

        td
        {
            border: 1px solid skyblue;
        }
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

        <div class="div_deg">

            <table>
                <tr>
                    <th>Product Title</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Remove</th>
                </tr>

            <@php
                $value = 0;
            @endphp

                @foreach ($cart as $c)
                <tr>
                    <td>{{$c->product->title}}</td>
                    <td>{{$c->product->price}}</td>
                    <td>
                        <img width="150" height="120" src="/products/{{ $c->product->image }}" alt="">
                    </td>
                    <td>
                        <a class="btn btn-danger" href="{{ url('delete_cart',$cart->id) }}" >Remove</a>
                    </td>
                </tr>
                @endforeach

                <@php

                    $value = $value + $cart->product->price;
                @endphp

            </table>

        </div>





    <h1>{{ $c->product_id }}</h1>
    <h1>{{ $c->product->title }}</h1>
    <h1>{{ $c->user->name }}</h1>








  <!-- info section -->

   @include('home.footer')

</body>

</html>
