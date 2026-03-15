<div id="new">
    @if (Cart::instance('wishlist')->count() > 0)
    <div class="container">
        <div class="grid" style="padding-top: 120px;">
            @foreach (Cart::instance('wishlist')->content() as $item)
            <div class="box">
                <a wire:click.prevent="destroy('{{ $item->rowId }}')"><i class="fa-solid fa-heart heart"></i></a>
                <a href="{{ route('profile',$item->model->slug) }}">
                    <img src="{{ asset('uploads/product_images/') }}/{{ $item->model->image }}" alt="" />
                    <div class="text">
                        <p>{{ $item->model->mainTitle }}</p>
                        <span>{{ $item->model->subTitle }}</span>
                        <h5>{{ $item->model->price }} EGP</h5>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @else
        <div class="container">
        <div class="grid" style="padding-top: 120px;">

            <h1>No Items IN Wishlist</h1>
        </div>
        </div>
    @endif
</div>
