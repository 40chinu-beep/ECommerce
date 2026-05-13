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

        .cart_value
        {
            text-align: center;
            margin-bottom: 70px;
            padding: 18px;
        }

        .order_deg
        {
            padding-right: 100px;
            margin-top: -40px;
        }

        label
        {
            display: inline-block;
            width: 150px;
        }

        .div_gap
        {
           padding: 20px;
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

        <div class="order_deg">

             <form action="{{ url('confirm_order') }}" method="POST" >

                @csrf

                <div class="div_gap">
                    <label for="">Receiver Name</label>
                    <input type="text" name="name" value="{{Auth::user()->name}}">
                </div>
                <div class="div_gap">
                    <label for="">Receiver Address</label>
                    <textarea name="address" id=""> {{Auth::user()->address}}</textarea>
                </div>
                <div class="div_gap">
                    <label for="">Receiver Phone</label>
                    <input type="text" name="phone" value="{{Auth::user()->phone}}">
                </div>
                <div class="div_gap">
                    <input class="btn btn-primary" type="submit" value="Case On Delivery">
                    <input class="btn btn-primary" type="submit" value="Case On Delivery">
                </div>

             </form>

        </div>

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
                    <a class="btn btn-danger" href="{{ url('delete_cart',$c->id) }}" >Remove</a>
                </td>
            </tr>

            @php

                $value = $value + $c->product->price;

            @endphp


            @endforeach



        </table>

    </div>

    <div class="cart_value">

        <h3>Total Value Of Cart is : ${{ $value }}</h3>

    </div>



  <!-- info section -->

   @include('home.footer')

</body>

</html>
