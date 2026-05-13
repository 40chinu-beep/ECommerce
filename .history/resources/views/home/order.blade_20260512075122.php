<!DOCTYPE html>
<html>

<head>

    @include('home.css')

    <style>
        body {
            background: #f5f5f5;
        }

        /* Container */
        .order-container {
            max-width: 1000px;
            margin: 40px auto;
        }

        /* Order card */
        .order-box {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        /* Left side */
        .order-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .order-left img {
            width: 110px;
            height: 110px;
            object-fit: contain;
            background: #f7f7f7;
            padding: 5px;
            border-radius: 8px;
        }

        .order-details h5 {
            margin: 0;
            font-size: 18px;
        }

        .order-details p {
            margin: 5px 0;
            color: #666;
        }

        /* Status badge */
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            color: #fff;
            font-size: 14px;
        }

        .pending {
            background: orange;
        }

        .delivered {
            background: green;
        }

        .cancelled {
            background: red;
        }

        /* Empty message */
        .empty {
            text-align: center;
            font-size: 20px;
            color: #777;
            margin-top: 50px;
        }

    </style>

</head>

<body>

<div class="hero_area">
    @include('home.header')
</div>

@if(session()->has('message'))
    <div class="alert alert-success text-center">
        {{ session()->get('message') }}
    </div>
@endif

<div class="order-container">

    @forelse ($order as $ord)

    <div class="order-box">

        <div class="order-left">
            <img src="/products/{{ $ord->product->image }}" alt="">

            <div class="order-details">
                <h5>{{ $ord->product->title }}</h5>
                <p>Price: ₹{{ $ord->product->price }}</p>
            </div>
        </div>

        <!-- Status -->
        <div>
            @if($ord->status == 'pending')
                <span class="status pending">Pending</span>
            @elseif($ord->status == 'delivered')
                <span class="status delivered">Delivered</span>
            @else
                <span class="status cancelled">{{ $ord->status }}</span>
            @endif
        </div>

    </div>

    @empty

    <div class="empty">
        No Orders Found 😔
    </div>

    @endforelse

</div>

@include('home.footer')

</body>
</html>
