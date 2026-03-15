<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Yanone+Kaffeesatz:wght@200;300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/front/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap.min.css') }}">
    <title>login</title>
</head>

<body>

    <header>
        <div class="top">
            <div class="left">
                @if (Auth::check())
                <a href="./account.html"><span><i class="fa-solid fa-user"></i>My Account</span>
                </a>
                <a href="{{ route('user.orders') }}"><span><i class="fa-solid fa-bag-shopping"></i>Orders</span>
                </a>
                @endif
            </div>
            <div class="right">
                <a href="{{ route('user.ordertracking') }}"><span><i class="fa-solid fa-truck"></i>order tracking</span>
                </a>
            </div>
        </div>
        <div class="container">
            <div class="logo">
                <span class="blue">online <span class="bink">store</span></span>
            </div>
            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                <li><a href="#">Offer</a></li>
                <li><a href="{{ route('shop') }}">Shop</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                @if (!Auth::check())
                <a href="{{ route('login') }}"><i class="fa-solid fa-arrow-right-to-bracket"></i></a>

                @endif
                <a href="{{ route('fav') }}"><i class="fa-regular fa-heart"></i></a>
                <a href="{{ route('cart') }}"><i class="fa-solid fa-cart-shopping"></i></a>
            </ul>
            <ul class="nav-icons">
                @if (!Auth::check())
                <a href="{{ route('login') }}"><i class="fa-solid fa-arrow-right-to-bracket"></i></a>
                @endif                <a href="{{ route('fav') }}"><i class="fa-regular fa-heart"></i></a>
                <a href="{{ route('cart') }}"><i class="fa-solid fa-cart-shopping"></i></a>
                <a href="#"><i class="fa-solid fa-bars" id="menubtn"></i></a>
            </ul>
            <div id="sidenav">
                <ul>
                    <li><a href="/">HOME</a></li>
                    <li><a href="#">Offer</a></li>
                    <li><a href="{{ route('shop') }}">shop</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
    </header>
    <div class="container-fluid ps-md-0 pt-5">
        <div class="row g-0">
            <div class="d-none d-md-flex col-md-4 col-lg-6 bg-image"></div>
            <div class="col-md-8 col-lg-6">
                <div class="login d-flex align-items-center py-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-9 col-lg-8 mx-auto">
                                <h3 class="login-heading mb-4">Welcome back!</h3>

                                <!-- Sign In Form -->
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="form-floating mb-3">
                                        <input id="email" type="email"
                                            class="form-control @error('email') is-invalid @enderror" name="email"
                                            value="{{ old('email') }}" required autocomplete="email" autofocus>
                                        <label for="floatingInput">Email address</label>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input id="password" type="password"
                                            class="form-control @error('password') is-invalid @enderror" name="password"
                                            required autocomplete="current-password">

                                        <label for="floatingPassword">Password</label>
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>  
                                    <div class="d-grid">
                                        <button class="btn btn-lg btn-primary btn-login text-uppercase fw-bold mb-2"
                                            type="submit">Sign in</button>
                                        <div class="text-center">
                                            <a class="small" href="{{ route('password.request') }}">Forgot password?</a>
                                        </div>
                                        <div class="text-center">
                                            <a class="small" href="{{ route('register') }}">Not a member? Sign up
                                                now</a>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class=" footer ">
        <div class=" container ">
            <div class=" box-4 ">
                <h3>online Store</h3>
                <ul class=" social ">
                    <li>
                        <a href=" # " class=" facebook ">
                            <i class=" fab fa-facebook-f "></i>
                        </a>
                    </li>
                    <li>
                        <a href=" # " class=" twitter ">
                            <i class=" fab fa-twitter "></i>
                        </a>
                    </li>
                    <li>
                        <a href=" # " class=" youtube ">
                            <i class=" fab fa-youtube "></i>
                        </a>
                    </li>
                </ul>
                <p class=" text ">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Temporibus nulla rem, dignissimos iste
                    aspernatur
                </p>
            </div>
            <div class=" box-4 ">
                <ul class=" links ">
                    <li><a href="./index.html">Home</a></li>
                    <li><a href=" # ">Offer</a></li>
                    <li><a href="./shop.html">Shop</a></li>
                    <li><a href=" #new ">New Arrivals</a></li>
                    <li><a href="./contact.html">Contact</a></li>
                </ul>
            </div>
            <div class=" box-4 ">
                <div class=" line ">
                    <i class=" fas fa-map-marker-alt fa-fw "></i>
                    <div class=" info ">Egypt, Giza, Inside The Sphinx, Room Number 220</div>
                </div>
                <div class=" line ">
                    <i class=" far fa-clock fa-fw "></i>
                    <div class=" info ">Business Hours: From 10:00 To 18:00</div>
                </div>
                <div class=" line ">
                    <i class=" fas fa-phone-volume fa-fw "></i>
                    <div class=" info ">
                        <span>+20123456789</span>
                        <span>+20198765432</span>
                    </div>
                </div>
            </div>
        </div>
        <p class=" copyright "> © 2022 All rights reserved , coded with ❤️ by EA </p>
    </div>

    <script src="{{ asset('assets/front/js/main.js') }}"></script>
</body>

</html>
