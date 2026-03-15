<div>
    <div class="landing swiper mySwiper ">
        <div class="swiper-wrapper">
            <div class="slide-1 swiper-slide">
                <div class="container">
                    <div class="title">
                        <h1>
                            DISCOVER THE <br /> EVOLUTION OF <br /> AIR
                        </h1>
                    </div>
                    <button>Shop Now</button>
                    <a href="#new" class="scroll-down"></a>
                </div>

            </div>
            <div class="slide-2 swiper-slide">
                <div class="container">
                    <div class="title">
                        <h1>
                            BASKETBALL <br /> ESSENTIALS
                        </h1>
                    </div>
                    <button>Shop Now</button>
                    <a href="#new" class="scroll-down"></a>
                </div>

            </div>
            <div class="slide-3 swiper-slide">
                <div class="container">
                    <div class="title">
                        <h1>
                            AL RIHLA <br>
                            Your journey starts now.
                    </div>
                    <button>Shop Now</button>
                    <a href="#new" class="scroll-down"></a>
                </div>

            </div>
        </div>
        <!-- <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div> -->
    </div>
    <div id="new">
        <div class="container">
            <div class="bg">
                <div class="title">
                    <h3>New Arrivals</h3>
                </div>
            </div>
            <div class="grid grid-66">
                @php
                    $witems = Cart::instance('wishlist')
                        ->content()
                        ->pluck('id');
                @endphp
                @foreach ($nproducts as $nproduct)
                    <div class="box">
                        @if ($witems->contains($nproduct->id))
                            <a href="#" wire:click.prevent="removeFromWishlist({{ $nproduct->id }})"> <i
                                    class="fa fa-heart"></i> </a>
                        @else
                            <a
                                wire:click.prevent="addToWishlist({{ $nproduct->id }},'{{ $nproduct->mainTitle }}',{{ $nproduct->price }})">
                                <i class="fa-regular fa-heart heart"></i> </a>
                        @endif
                        <a href="{{ route('profile', $nproduct->slug) }}">
                            <img src="{{ asset('uploads/product_images/' . $nproduct->image) }}" alt="" />
                            <div class="text">
                                <p>{{ $nproduct->mainTitle }}</p>
                                <span>{{ $nproduct->subTitle }}</span>
                                <h5>{{ $nproduct->price }} EGP</h5>
                            </div>
                        </a>
                    </div>
                @endforeach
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
            </div>
            <div class="grid grid-77">
                @foreach ($Mproducts as $mproduct)
                    <div class="box">
                        @if ($witems->contains($mproduct->id))
                            <a href="#" wire:click.prevent="removeFromWishlist({{ $mproduct->id }})"> <i
                                    class="fa fa-heart"></i> </a>
                        @else
                            <a
                                wire:click.prevent="addToWishlist({{ $mproduct->id }},'{{ $mproduct->mainTitle }}',{{ $mproduct->price }})">
                                <i class="fa-regular fa-heart heart"></i> </a>
                            @endif <a href="{{ route('profile', $mproduct->slug) }}">
                                <img src="{{ asset('uploads/product_images/' . $mproduct->image) }}" alt="" />
                                <div class="text">
                                    <p>{{ $mproduct->mainTitle }}</p>
                                    <span>{{$mproduct->subTitle}}</span>
                                    <h5>{{ $mproduct->price }} EGP</h5>
                                </div>
                            </a>
                    </div>
                @endforeach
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
            </div>
            <div class="grid grid-66">
                @foreach ($Wproducts as $wproduct)
                    <div class="box">
                        @if ($witems->contains($wproduct->id))
                            <a href="#" wire:click.prevent="removeFromWishlist({{ $wproduct->id }})"> <i
                                    class="fa fa-heart"></i> </a>
                        @else
                            <a
                                wire:click.prevent="addToWishlist({{ $wproduct->id }},'{{ $wproduct->mainTitle }}',{{ $wproduct->price }})">
                                <i class="fa-regular fa-heart heart"></i> </a>
                            @endif <a href="{{ route('profile', $wproduct->slug) }}">
                                <img src="{{ asset('uploads/product_images/' . $wproduct->image) }}" alt="" />
                                <div class="text">
                                    <p>{{ $wproduct->mainTitle }}</p>
                                    <span>{{$wproduct->subTitle}}</span>
                                    <h5>{{ $wproduct->price }} EGP</h5>
                                </div>
                            </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @if ($Aproducts->count() > 0)
        <div id="Accessories">
            <div class="container">
                <div class="bg">
                    <div class="title">
                        <h3>Accessories</h3>
                    </div>
                </div>
                <div class="grid grid-77">
                    @forelse ($Aproducts as $aproduct)
                        <div class="box">
                            @if ($witems->contains($aproduct->id))
                                <a href="#" wire:click.prevent="removeFromWishlist({{ $aproduct->id }})"> <i
                                        class="fa fa-heart"></i> </a>
                            @else
                                <a
                                    wire:click.prevent="addToWishlist({{ $aproduct->id }},'{{ $aproduct->mainTitle }}',{{ $aproduct->price }})">
                                    <i class="fa-regular fa-heart heart"></i> </a>
                                @endif <a href="{{ route('profile', $aproduct->slug) }}">
                                    <img src="{{ asset('uploads/product_images/' . $aproduct->image) }}" alt="" />
                                    <div class="text">
                                        <p>{{ $aproduct->mainTitle }}</p>
                                    <span>{{$aproduct->subTitle}}</span>
                                        <h5>{{ $aproduct->price }} EGP</h5>
                                    </div>
                                </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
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


</div>
