<div class="cart">
    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --main-color: #141e27;
            --main-color-alt: #fe4c50;
            --main-transition: 0.3s;
            --main-padding-top: 80px;
            --main-padding-bottom: 80px;
            --section-background: #ececec;
        }

        ol,
        ul {
            padding-left: 0 !important;
        }

        body {
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Yanone Kaffeesatz", sans-serif;
        }

        a {
            text-decoration: none;
        }

        ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .container {
            padding-left: 50px;
            padding-right: 50px;
            margin-left: auto;
            margin-right: auto;
        }

        .up {
            position: fixed;
            bottom: 10px;
            right: -50px;
            background-color: var(--main-color);
            color: white;
            font-weight: bold;
            font-size: 15px;
            padding: 10px;
            border-radius: 4px;
            font-family: Arial, Tahoma;
            cursor: pointer;
            transition: 0.2s;
            width: 40px;
            text-align: center;
            opacity: 0.4;
            z-index: 100;
        }

        .up:hover {
            opacity: 1;
        }

        .up.show {
            right: 10px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            padding-left: 50px;
            padding-right: 50px;
            margin-left: auto;
            margin-right: auto;
            align-items: center;
            padding-top: 5px;
            background-color: #ddd;
            height: 30px;
            padding-bottom: 5px;
        }

        .top .left span:last-child {
            padding-left: 10px;
        }

        .top span i {
            margin-right: 5px;
        }

        .top span {
            color: var(--main-color);
        }

        .top span:hover {
            color: var(--main-color-alt);
        }

        header {
            height: 85px !important;
            background-color: white;
            box-shadow: 0 0 10px #00000050;
            position: fixed;
            width: 100%;
            z-index: 100;
        }

        header {
            height: 55px;
            background-color: white;
            box-shadow: 0 0 10px #00000050;
            position: fixed;
            width: 100%;
            z-index: 100;
        }

        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header .nav-links {
            display: flex;
            align-items: center;
            margin-top: 10px;
        }

        header .logo {
            font-size: 33px !important;
            margin-top: 10px;
            font-family: "Yanone Kaffeesatz", sans-serif !important;
        }

        header .blue {
            color: var(--main-color);
        }

        header .bink {
            color: var(--main-color-alt);
        }

        header .nav-links li {
            padding: 0 20px;
        }

        header .nav-links a {
            color: var(--main-color);
            font-size: 18px;
            font-family: "Yanone Kaffeesatz", sans-serif !important;
        }

        header .nav-links i {
            padding: 0 10px;
        }

        header .nav-icons i {
            padding: 0 8px;
            font-size: 18px;
            color: var(--main-color);
        }

        header .nav-icons {
            margin-top: 10px;
            display: none;
        }

        #sidenav {
            width: 250px;
            height: 100vh;
            position: fixed;
            right: -250px;
            top: 100px;
            background: white;
            z-index: 100;
            transition: 0.5s;
        }

        #sidenav ul li {
            list-style: none;
            margin: 50px 20px;
        }

        #sidenav ul li a {
            text-decoration: none;
            color: var(--main-color);
        }

        #menubtn {
            z-index: 100;
            cursor: pointer;
        }

        @media (max-width: 850px) {
            header .nav-links {
                display: none;
            }

            .nav-icons {
                display: block !important;
            }
        }

        @media (max-width: 776px) {
            .nav-icons i {
                font-size: 16px !important;
            }

            .container {
                margin-left: auto;
                margin-right: auto;
                padding-left: 10px;
                padding-right: 10px;
            }
        }

        .order {
            padding-top: 120px;
        }

        .information {
            width: 100%;
            border-top: 1px solid rgb(180, 180, 180);
        }

        .information p:first-of-type {
            margin-top: 15px;
        }

        .information p {
            margin-bottom: 0;
            margin-top: 8px;
        }

        .order-status {
            margin-bottom: 10px;
        }

        .order-num {
            text-align: center;
        }

        .order-num h2 {
            font-weight: bold;
            font-size: 28px;
        }

        .cart {
            padding-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-info {
            display: flex;
            flex-wrap: wrap;
        }

        th {
            text-align: left;
            padding: 10px;
            color: #f2f2f2;
            background-color: var(--main-color-alt);
        }

        td {
            padding: 10px 5px;
        }

        @media (max-width: 570px){
  td  {
    font-size: 12px;
  }
}
        td input {
            width: 40px;
            height: 30px;
            padding: 5px;
        }

        td input:focus {
            outline: none;
        }

        td a {
            color: var(--main-color-alt);
            font-size: 12px;
        }

        td img {
            width: 80px;
            height: 80px;
            margin-right: 10px;
        }

        td p {
            margin-top: 0;
            margin-bottom: 0;
        }

        .total {
            display: flex;
            justify-content: flex-end;
            flex-basis: 70%;
        }

        .total table {
            border-top: 3px solid var(--main-color-alt);
            max-width: 460px;
        }

        td:last-child {
            text-align: right;
        }

        th:last-child {
            text-align: right;
        }

        .btn input {
            height: 35px;
            width: 200px;
            border-radius: 20px;
            border: 1px solid #313131;
            padding-left: 20px;
        }

        .btn .apply {
            background-color: var(--main-color);
            width: 150px;
            height: 35px;
            border-radius: 20px;
            border: 1px solid #313131;
            cursor: pointer;
            margin-left: 5px;
        }

        .btn .apply a {
            color: white;
        }

        .btn {
            margin-top: 30px;
            display: flex;
            justify-content: end;
        }

        .button {
            flex-direction: column;
            flex-wrap: wrap;
            display: flex;
        }

        .cart .container {
            padding-top: 90px;
            margin: 0 auto;
        }

        .btn {
            margin-top: 30px;
            display: flex;
            justify-content: end;
        }

        .button {
            flex-direction: column;
            flex-wrap: wrap;
            display: flex;
        }

        .check {
            display: flex;
            justify-content: flex-end;
        }

        .check button {
            background-color: var(--main-color-alt);
            color: white;
            width: 340px;
            height: 40px;
            border: none;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }

        .bottom {
            display: flex;
            justify-content: space-between;
        }

        .footer {
            background-color: var(--main-color);
            padding-top: var(--main-padding-top);
            margin-top: 70px;
        }

        .footer .container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer .box-4 h3 {
            color: white;
            font-size: 50px !important;
            margin: 0 0 20px !important;
            font-family: "Yanone Kaffeesatz", sans-serif !important;
            ;
        }

        .footer .box-4 .social {
            display: flex;
        }

        .footer .box-4 .social li {
            margin-right: 10px;
        }

        .footer .box-4 .social li a {
            background-color: #313131;
            color: #b9b9b9;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 50px;
            height: 50px;
            font-size: 20px;
            transition: var(--main-transition);
        }

        .footer .box-4 .social .facebook:hover {
            background-color: #1877f2;
        }

        .footer .box-4 .social .twitter:hover {
            background-color: #1da1f2;
        }

        .footer .box-4 .social .youtube:hover {
            background-color: #ff0000;
        }

        .footer .box-4 .text {
            line-height: 2;
            color: #b9b9b9;
        }

        .footer .box-4 .links li {
            padding: 15px 0;
            transition: var(--main-transition);
        }

        .footer .box-4 .links li:not(:last-child) {
            border-bottom: 1px solid #444;
        }

        .footer .box-4 .links li:hover {
            padding-left: 10px;
        }

        .footer .box-4 .links li:hover a {
            color: white;
        }

        .footer .box-4 .links li a {
            color: #b9b9b9;
            transition: var(--main-transition);
        }

        .footer .box-4 .links li a::before {
            font-family: "Font Awesome 5 Free";
            content: "\F101";
            font-weight: 900;
            margin-right: 10px;
            color: var(--main-color);
        }

        .footer .box-4 .line {
            display: flex;
            align-items: center;
            color: #b9b9b9;
            margin-bottom: 30px;
        }

        .footer .box-4 .line i {
            font-size: 25px;
            color: var(--main-color);
            margin-right: 10px;
        }

        .footer .box-4 .line .info {
            line-height: 1.7;
            flex: 1;
        }

        .footer .box-4 .line .info span {
            display: block;
        }

        .footer .footer-gallery img {
            width: 78px;
            border: 3px solid white;
            margin: 2px;
        }

        .footer .copyright {
            padding: 25px 0;
            text-align: center;
            color: white;
            margin: 50px 0 0;
            border-top: 1px solid #444;
        }

        @media (max-width: 767px) {
            .footer .box-4 .line {
                flex-direction: column;
            }
        }

        @media (max-width: 767px) {
            .footer .box-4 .line i {
                margin-right: 0;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 767px) {
            .footer .box-4 .social {
                justify-content: center;
            }
        }

        @media (max-width: 767px) {
            .footer {
                text-align: center;
            }
        }

        .custom-select {
            position: relative;
            font-family: Arial;
            right: -82%;
        }

        .custom-select select {
            display: none;
        }

        .select-selected:after {
            position: absolute;
            content: "";
            top: 15px;
            right: 18px;
            width: 0;
            height: 0;
            border: 6px solid transparent;
            border-color: black transparent transparent transparent;
        }

        .select-selected.select-arrow-active:after {
            border-color: transparent transparent black transparent;
            top: 7px;
        }

        .select-items div,
        .select-selected {
            color: var(--main-color);
            padding: 8px 16px;
            border: 1px solid transparent;
            border-color: transparent transparent rgba(0, 0, 0, 0.1) transparent;
            cursor: pointer;
            width: 190px;
        }

        .select-items {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 99;
            background-color: white;
        }

        .select-hide {
            display: none;
        }

        .select-items div:hover,
        .same-as-selected {
            background-color: rgba(0, 0, 0, 0.1);
        }
    </style>
    @if (Cart::instance('cart')->count() > 0)
    <div class="container">
        <table>
            <tr>
                <th>Product</th>
                <th>Size</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            @foreach (Cart::instance('cart')->content() as $item)
            <tr>
                <td>
                    <div class="cart-info">
                        <img src="{{ asset('uploads/product_images/') }}/{{ $item->model->image }}" alt="img">
                        <div>
                            <p>{{ $item->model->mainTitle }}
                            </p>
                            <small>Price: {{ $item->model->price }} EGP</small>
                            <br>
                            <a href="#" wire:click.prevent="destroy('{{ $item->rowId }}')">Remove</a>

                        </div>
                    </div>
                </td>
                <td>
                    <?php
                    if ($item->options->has('size')) {
                        echo $item->options->size;
                    }
                    ?>
                </td>
                <td>
                    <div class="qty">
                        <a href="" wire:click.prevent="decreaseQuantity('{{ $item->rowId }}')"><i class="fa-solid fa-minus"></i></a>
                        <input type="text" name="product-quatity" value="{{ $item->qty }}" data-max="120" pattern="[0-9]*">
                        <a href="" wire:click.prevent="increaseQuantity('{{ $item->rowId }}')"><i class="fa-solid fa-plus"></i></a>
                    </div>
                </td>
                <td class="price-1"> {{ $item->subtotal }} EGP</td>
            </tr>
            @endforeach
        </table>
        <div class="total">
            <table>
                @if (Session::has('coupon'))
                <tr>
                    <td>Subtotal</td>
                    <td>{{ number_format($subtotalAfterDiscount, 2) }} EGP</td>
                </tr>
                <tr>
                    <td>Tax</td>
                    <td>25 EGP</td>
                </tr>
                <tr>
                    <td>Coupon: {{ Session::get('coupon')['code'] }} &nbsp; <a href="#" wire:click.prevent="removeCoupon"> <i class="fa fa-times text-danger"></i>
                        </a></td>
                    @if(Session::get('coupon')['type'] == 'fixed' )
                    <td>{{ Session::get('coupon')['value'] }} EGP</td>
                    @else
                    <td>{{ Session::get('coupon')['value'] }} %</td>
                    @endif
                </tr>
                <tr>
                    <td>Total</td>
                    <td>{{ number_format($totalAfterDiscount, 2) }} EGP</td>
                </tr>
                @else
                <tr>
                    <td>Subtotal</td>
                    <td>{{ Cart::instance('cart')->subTotal() }} EGP</td>
                </tr>
                <tr>
                    <td>Shipping</td>
                    <td>25 EGP</td>
                </tr>
                <tr>
                    <td>Total</td>
                    <td>{{ Cart::instance('cart')->subtotal() + 25}} EGP</td>
                </tr>
                @endif
            </table>
        </div>

        <div class="button">
            <div class="btn">
                <form wire:submit.prevent="applyCouponCode">
                    <input type="text" wire:model="couponCode">
                    <button type="submit" class="apply" style="color: white;">Apply Coupon</button>
                </form>
            </div>
            <div class="check">
                <a href="{{ route('checkout') }}"><button>Checkout</button></a>
            </div>
        </div>
        @else
        <div class="container">
            <h1 style="text-align: center">No Items In Cart</h1>

        </div>
        @endif
    </div>
</div>
</div>