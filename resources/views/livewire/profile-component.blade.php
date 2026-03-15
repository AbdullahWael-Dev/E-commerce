<div>
        <div class="profile">
            <div class="container">
                <div class="row">
                    <div class="col-2 right-revale">
                        <img src="{{ asset('uploads/product_images/' . $product->image) }}" alt="img" width="450px" height="450px"
                            id="proudect-img">
                        <div class="small-img-row">
                            @foreach ($product->images as $image)
                                <div class="small-img-col">
                                    <img src="{{ asset('uploads/product_images/sub_images/' . $image->image) }}" alt="img"
                                        width="100%" class="small-img">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-2 left-revale">
                        <p>Home / {{ $product->mainTitle }}</p>
                        <h1>{{ $product->mainTitle }}</h1>
                        <span>{{ $product->subTitle }}</span>
                        <div class="star">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        @if ($product->size)
                        <select wire:model="size">
                            <option selected>select size</option>
                            @php
                                $sizes = explode(',',$product->size);
                            @endphp
                            @foreach ($sizes as $size)
                                <option value="{{ $size }}">{{ $size }}</option>
                            @endforeach
                        </select>
                        @endif
                        <div class="qty">
                            <a href="" wire:click.prevent="decreaseQuantity"><i class="fa-solid fa-minus"></i></a>
                            <input type="text" value="1" data-max="120" pattern="[0-9]*" min="1" wire:model="qty" disabled>
                            <a href="" wire:click.prevent="increaseQuantity"><i class="fa-solid fa-plus"></i></a>
                        </div>
                        <button><a href="#" class="btn" wire:click.prevent="store({{ $product->id }},'{{ $product->mainTitle }}',{{ $product->price }})">Add To Cart</a></button>
                        <h4>{{ $product->price }} EGP</h4>
                        <h4>Color: {{ $product->color }}</h4>
                        <h3>Product Details <i class="fa-solid fa-indent"></i></h3>
                        <p>{{ $product->description }}.</p>
                    </div>
                </div>
            </div>

        </div>
        <div id="new" style="padding-top: 130px;">
            <div class="container">
                <div class="bg">
                    <div class="title">
                        <h3>Related Products</h3>
                    </div>
                    <div class="link">
                        <a href="
                        #">View All<i class="fa-solid fa-angles-right"></i></a>
                    </div>
                </div>
                <div class="grid grid-22">
                    @php
                        $witems = Cart::instance('wishlist')
                            ->content()
                            ->pluck('id');
                    @endphp
                    @foreach ($related_product as $product)
                    <div class="box">
                            @if ($witems->contains($product->id))
                                <a href="#" wire:click.prevent="removeFromWishlist({{ $product->id }})"> <i
                                        class="fa fa-heart"></i> </a>
                            @else
                                <a
                                    wire:click.prevent="addToWishlist({{ $product->id }},'{{ $product->mainTitle }}',{{ $product->price }})">
                                    <i class="fa-regular fa-heart heart"></i> </a>
                            @endif                       
                             <a href="{{route('profile',$product->slug)}}">
                            <img src="{{ asset('uploads/product_images/' . $product->image) }}" alt="" />
                            <div class="text">
                                <p>{{ $product->mainTitle }}</p>
                                <span>{{ $product->category->name }} {{ $product->mainTitle }}</span>
                                <h5>{{ $product->price }} EGP</h5>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
</div>
