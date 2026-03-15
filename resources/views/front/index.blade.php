@extends('layouts.front')
@section('content')
    <span class="up"><i class="fa-solid fa-arrow-up"></i></span>
    <header>
        <div class="top">
            <div class="left">
                @if (Auth::check())
                    <a href="#"><span><i class="fa-solid fa-user"></i>My Account</span>
                    </a>
                    <a href="#"><span><i class="fa-solid fa-bag-shopping"></i>Orders</span>
                    </a>
                @endif
            </div>
            <div class="right">
                <a href="./checkorder.html"><span><i class="fa-solid fa-truck"></i>order tracking</span>
                </a>
            </div>
        </div>
        <div class="container">
            <div class="logo">
                <span class="blue">online <span class="bink">store</span></span>
            </div>
            <ul class="nav-links">
                <li><a href="./index.html">Home</a></li>
                <li><a href="./shop.html">Shop</a></li>
                <li><a href="./contact.html">Contact</a></li>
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
                <a href="./fav.html"><i class="fa-regular fa-heart"></i></a>
                <a href="./cart.html"><i class="fa-solid fa-cart-shopping"></i></a>
            </ul>
            <ul class="nav-icons">
                @if (!Auth::check())
                    <a href="{{ route('login') }}"><i class="fa-solid fa-arrow-right-to-bracket"></i></a>
                    @endif <a href="./fav.html"><i class="fa-regular fa-heart"></i></a>
                    <a href="./cart.html"><i class="fa-solid fa-cart-shopping"></i></a>
                    <a href="#"><i class="fa-solid fa-bars" id="menubtn"></i></a>
            </ul>
            <div id="sidenav">
                <ul>
                    <li><a href="./index.html">HOME</a></li>
                    <li><a href="#">Offer</a></li>
                    <li><a href="./shop.html">shop</a></li>
                    <li><a href="./contact.html">Contact</a></li>
                </ul>
            </div>
        </div>
    </header>
    <div class="landing">
        <div class="container">
            <div class="title">
                <h1>
                    DISCOVER THE <br /> EVOLUTION OF <br /> AIR
                </h1>
            </div>
            <button>Find a Store</button>
            <a href="#new" class="scroll-down"></a>
        </div>
    </div>
    <div id="new">
        <div class="container">
            <div class="bg">
                <div class="title">
                    <h3>New Arrivals</h3>
                </div>
                <div class="link">
                    <a href="
                            #">View All<i class="fa-solid fa-angles-right"></i></a>
                </div>
            </div>
            <div class="grid">
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="./profile.html">
                        <img src="./image/4f37fca8-6bce-43e7-ad07-f57ae3c13142.webp" alt="" />
                        <div class="text">
                            <p>Nike Air Force 1 '07</p>
                            <span>Men's Shoes</span>
                            <h5>300 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="./profile.html">
                        <img src={{ asset('assets/front/image/c0789db6-c197-4b48-b40d-8c32ace8c101.webp') }} alt="" />
                        <div class="text">
                            <p>Nike Air Trainer 1 SP</p>
                            <span>Men's Shoes</span>
                            <h5>350 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/e3112e03-30cb-4532-9be4-bcc9ca503840.webp" alt="" />
                        <div class="text">
                            <p>Nike Pro Dri-FIT</p>
                            <span>Men's Short-Sleeve Top</span>
                            <h5>150 EGP <span>200 EGP</span></h5>
                        </div>
                        <div class="offer">
                            <p style="font-size: 16px !important;">15% off</p>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/c84d108b-3557-4b86-84b5-d4f408a3929f.webp" alt="" />
                        <div class="text">
                            <p>Nike Sportswear Essentials</p>
                            <span>Oversized Crew Sweatshirt</span>
                            <h5>250 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/06a2c98e-c2f8-44a5-8468-b3e595accaf1.webp" alt="" />
                        <div class="text">
                            <p>Nike Dri-FIT Standard Issue</p>
                            <span>Men's Basketball Pants</span>
                            <h5>175 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/0151184_designed-for-gameday-premium-full-zip-jacket_hg5861_standard-view.jpeg"
                            alt="" />
                        <div class="text">
                            <p>PREMIUM FULL-ZIP JACKET</p>
                            <span>Men's Jacket</span>
                            <h5>550 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="./profile.html">
                        <img src="./image/a86fff8a-b9aa-480b-917e-19c9a029fcca.webp" alt="" />
                        <div class="text">
                            <p>React Infinity Run Flyknit 2</p>
                            <span>Women's Running Shoes</span>
                            <h5>450 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/33551d4c-b705-4e9d-8d08-d89bf5e4220b.webp" alt="" />
                        <div class="text">
                            <p>Nike Everyday Plus Cushion</p>
                            <span>Training No-Show Socks</span>
                            <h5>80 EGP</h5>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="ads">
        <div class="container">
            <div class="ads-banner">
                <img src="{{ asset('assets/front/image/6eaf8d4e-f380-4cf3-b3ef-b161845c4a16.webp') }}" alt="" />
                <div class="text">
                    <h3>AIR FORCE 1</h3>
                    <p>Born a legend.</p>
                    <button>shop</button>
                </div>
            </div>
        </div>
    </div>
    <div id="mens">
        <div class="container">
            <div class="bg">
                <div class="title">
                    <h3>Men's</h3>
                </div>
                <div class="link">
                    <a href="
                          #">View All<i class="fa-solid fa-angles-right"></i></a>
                </div>
            </div>
            <div class="grid">
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/4f37fca8-6bce-43e7-ad07-f57ae3c13142.webp" alt="" />
                        <div class="text">
                            <p>Nike Air Force 1 '07</p>
                            <span>Men's Shoes</span>
                            <h5>300 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/c0789db6-c197-4b48-b40d-8c32ace8c101.webp" alt="" />
                        <div class="text">
                            <p>Nike Air Trainer 1 SP</p>
                            <span>Men's Shoes</span>
                            <h5>350 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/e3112e03-30cb-4532-9be4-bcc9ca503840.webp" alt="" />
                        <div class="text">
                            <p>Nike Pro Dri-FIT</p>
                            <span>Men's Short-Sleeve Top</span>
                            <h5>150 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/359a2256-43a7-424b-a0ec-6e1dd821e0ab.webp" alt="" />
                        <div class="text">
                            <p>Sportswear Sport Essentials+</p>
                            <span>Fleece Pullover Hoodie</span>
                            <h5>250 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/06a2c98e-c2f8-44a5-8468-b3e595accaf1.webp" alt="" />
                        <div class="text">
                            <p>Nike Dri-FIT Standard Issue</p>
                            <span>Men's Basketball Pants</span>
                            <h5>175 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/0151184_designed-for-gameday-premium-full-zip-jacket_hg5861_standard-view.jpeg"
                            alt="" />
                        <div class="text">
                            <p>PREMIUM FULL-ZIP JACKET</p>
                            <span>Men's Jacket</span>
                            <h5>550 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/c4a6e617-f2a3-4a08-8e55-6e93cacf812e.webp" alt="" />
                        <div class="text">
                            <p>Nike Quest 4</p>
                            <span>Men's Road Running Shoes</span>
                            <h5>275 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/33551d4c-b705-4e9d-8d08-d89bf5e4220b.webp" alt="" />
                        <div class="text">
                            <p>Nike Everyday Plus Cushion</p>
                            <span>Training No-Show Socks</span>
                            <h5>80 EGP</h5>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="ads-2">
        <div class="container">
            <div class="ads-banner">
                <img src="{{ asset('assets/front/image/d.webp') }}" alt="" />
                <div class="text">
                    <h3>RAMADAN KAREEM</h3>
                    <p>Sale Up to 70% off selected items</p>
                    <button>shop</button>
                </div>
            </div>
        </div>
    </div>
    <div id="Women">
        <div class="container">
            <div class="bg">
                <div class="title">
                    <h3>Women's</h3>
                </div>
                <div class="link">
                    <a href="
                            #">View All<i class="fa-solid fa-angles-right"></i></a>
                </div>
            </div>
            <div class="grid">
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/4f37fca8-6bce-43e7-ad07-f57ae3c13142.webp" alt="" />
                        <div class="text">
                            <p>Nike Air Force 1 '07</p>
                            <span>Men's Shoes</span>
                            <h5>300 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/c0789db6-c197-4b48-b40d-8c32ace8c101.webp" alt="" />
                        <div class="text">
                            <p>Nike Air Trainer 1 SP</p>
                            <span>Men's Shoes</span>
                            <h5>350 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/e3112e03-30cb-4532-9be4-bcc9ca503840.webp" alt="" />
                        <div class="text">
                            <p>Nike Pro Dri-FIT</p>
                            <span>Men's Short-Sleeve Top</span>
                            <h5>150 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/c84d108b-3557-4b86-84b5-d4f408a3929f.webp" alt="" />
                        <div class="text">
                            <p>Nike Sportswear Essentials</p>
                            <span>Oversized Crew Sweatshirt</span>
                            <h5>250 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/06a2c98e-c2f8-44a5-8468-b3e595accaf1.webp" alt="" />
                        <div class="text">
                            <p>Nike Dri-FIT Standard Issue</p>
                            <span>Men's Basketball Pants</span>
                            <h5>175 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/0151184_designed-for-gameday-premium-full-zip-jacket_hg5861_standard-view.jpeg"
                            alt="" />
                        <div class="text">
                            <p>PREMIUM FULL-ZIP JACKET</p>
                            <span>Men's Jacket</span>
                            <h5>550 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/a86fff8a-b9aa-480b-917e-19c9a029fcca.webp" alt="" />
                        <div class="text">
                            <p>React Infinity Run Flyknit 2</p>
                            <span>Women's Running Shoes</span>
                            <h5>450 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/33551d4c-b705-4e9d-8d08-d89bf5e4220b.webp" alt="" />
                        <div class="text">
                            <p>Nike Everyday Plus Cushion</p>
                            <span>Training No-Show Socks</span>
                            <h5>80 EGP</h5>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div id="Accessories">
        <div class="container">
            <div class="bg">
                <div class="title">
                    <h3>Accessories</h3>
                </div>
                <div class="link">
                    <a href="
                            #">View All<i class="fa-solid fa-angles-right"></i></a>
                </div>
            </div>
            <div class="grid">
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/cc9de7d3-655a-4717-94f9-9b6f77b6d2b7.webp" alt="" />
                        <div class="text">
                            <p>Apple Watch Series 7</p>
                            <span>45mm starlight aluminium</span>
                            <h5>2000 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/878a00c7-8137-45c9-a65a-10aa4b5900bd.webp" alt="" />
                        <div class="text">
                            <p>Nike Brasilia 9.5</p>
                            <span>Training Backpack </span>
                            <h5>350 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/bzkomm4zvzpwne3yriji.webp" alt="" />
                        <div class="text">
                            <p>Nike Shoebox</p>
                            <span>Bag (10L)</span>
                            <h5>170 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/f1b8bb1d-2f88-43ae-9cf8-b9613f1b08f2.webp" alt="" />
                        <div class="text">
                            <p>Nike Flatspot xxll</p>
                            <span>sunglasses</span>
                            <h5>300 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/0119211_aeroready-3-stripes-baseball-cap_gm6278_front-view.jpeg" alt="" />
                        <div class="text">
                            <p>AEROREADY 3-STRIPES CAP</p>
                            <span>BASEBALL CAP</span>
                            <h5>165 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/0150292_al-rihla-pro-ball.jpeg" alt="" />
                        <div class="text">
                            <p>AL RIHLA PRO BALL</p>
                            <span>FIFA WORLD CUP BALL</span>
                            <h5>1150 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/0147087_adicolor-backpack_hd7152_front-view.jpeg" alt="" />
                        <div class="text">
                            <p>ADICOLOR BACKPACK</p>
                            <span>BACKPACK</span>
                            <h5>350 EGP</h5>
                        </div>
                    </a>
                </div>
                <div class="box">
                    <i class="fa-regular fa-heart heart" onclick="myFunction(this)"></i>
                    <a href="#">
                        <img src="./image/33551d4c-b705-4e9d-8d08-d89bf5e4220b.webp" alt="" />
                        <div class="text">
                            <p>Nike Everyday Plus Cushion</p>
                            <span>Training No-Show Socks</span>
                            <h5>80 EGP</h5>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="ads-2 pb">
        <div class="container">
            <div class="ads-banner">
                <img src="{{ asset('assets/front/image/worldcup-hp-d.webp') }}" alt=" " />
                <div class=" text ">
                    <h3>AL RIHLA</h3>
                    <p>Your journey starts now. The new Official FIFA World Cup™ Match Ball.</p>
                    <button>shop</button>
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
@endsection
