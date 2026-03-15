<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>online store</title>
   <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,200;0,300;1,200&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/front/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/style.css') }}" />
    {{-- <link rel="stylesheet" href="{{ asset('assets/front/css/shop.css') }}" /> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-
     alpha/css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    @yield('style')
    @livewireStyles
</head>

<body>
    <span class="up"><i class="fa-solid fa-arrow-up"></i></span>
    <header>
        <div class="top">
            <div class="left">
                @if (Auth::check())
                    <a href="{{ route('user.profile') }}"><span><i class="fa-solid fa-user"></i>My Account</span>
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
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('shop') }}">Shop</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                @if (!Auth::check())
                    <a href="{{ route('login') }}"><i class="fa-solid fa-arrow-right-to-bracket"></i></a>
                @else
                    <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endif
                <a href="{{route('fav')}}"><i class="fa-regular fa-heart"></i></a>
                <a href="{{ route('cart') }}"><i class="fa-solid fa-cart-shopping"></i></a>
            </ul>
            <ul class="nav-icons">
                @if (!Auth::check())
                    <a href="{{ route('login') }}"><i class="fa-solid fa-arrow-right-to-bracket"></i></a>
                    @endif <a href="{{route('fav')}}"><i class="fa-regular fa-heart"></i></a>
                    <a href="{{ route('cart') }}"><i class="fa-solid fa-cart-shopping"></i></a>
                    <a href="#"><i class="fa-solid fa-bars" id="menubtn"></i></a>
            </ul>
            <div id="sidenav">
                <ul>
                    <li><a href="/">HOME</a></li>
                    <li><a href="{{ route('shop') }}">shop</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
    </header>
    {{ $slot }}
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
                    <li><a href="{{ route('home') }}">Home</a></li>
                    
                    <li><a href="{{ route('shop') }}">Shop</a></li>
                    <li><a href="#new">New Arrivals</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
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
    <script src="{{ asset('assets/front/js/scrollreveal.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/java.js') }}"></script> 
    <script src="{{ asset('assets/front/js/main.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    
    <script>
        @if (Session::has('message'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.success("{{ session('message') }}");
        @endif

        @if (Session::has('error'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.error("{{ session('error') }}");
        @endif

        @if (Session::has('info'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.info("{{ session('info') }}");
        @endif

        @if (Session::has('warning'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.warning("{{ session('warning') }}");
        @endif
    </script>
    @livewireScripts
    @yield('scripts')
</body>

</html>
