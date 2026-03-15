<div>

    <div id="new" style="padding-top: 120px !important;">
        <div class="container">
            <div class="bg">
                <div class="title">
                    <h3>All product</h3>
                </div>
            </div>
            <div class="grid">
                @if ($products->count() > 0)
                    @php
                        $witems = Cart::instance('wishlist')
                            ->content()
                            ->pluck('id');
                    @endphp
                    @foreach ($products as $product)
                        <div class="box">
                            @if ($witems->contains($product->id))
                                <a href="#" wire:click.prevent="removeFromWishlist({{ $product->id }})"> <i
                                        class="fa fa-heart"></i> </a>
                            @else
                                <a
                                    wire:click.prevent="addToWishlist({{ $product->id }},'{{ $product->mainTitle }}',{{ $product->price }})">
                                    <i class="fa-regular fa-heart heart"></i> </a>
                                @endif <a href="{{ route('profile', $product->slug) }}">
                                    <img src="{{ asset('uploads/product_images/' . $product->image) }}" alt="" />
                                    <div class="text">
                                        <p>{{ $product->mainTitle }}</p>
                                        <span>{{ $product->subTitle }}</span>
                                        <h5>{{ $product->price }} EGP</h5>
                                    </div>
                                </a>
                        </div>
                    @endforeach
                @else
                    <div class="container">

                        <h3>No items In Shop</h3>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
