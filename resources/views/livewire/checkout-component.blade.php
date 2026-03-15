<div class="check">
    <div class="container">
        <div class="row">
            <div class="col-3">
                <h2>Billing & Shipping</h2>
                <form wire:submit.prevent="placeOrder" class="form">
                    <div class="name">
                        <input type="text" placeholder="First Name" wire:model="firstname" />
                        <br />
                        <input type="text" placeholder="Last Name" wire:model="lastname" />
                    </div>
                    <div class="info">
                        <input type="text" wire:model="country" placeholder="Country">

                        <br />
                        <input type="text" wire:model="governorate" placeholder="Governorate">
                        <br />
                        <input type="text" placeholder="Address" wire:model="address" />
                        <br />
                        <input type="text" placeholder="Phone Number" wire:model="mobile" />
                    </div>
                    <div class="btn">
                        <button type="submit" onclick="openPoup()">Place Order</button>
                    </div>
                </form>
            </div>
            <div class="col-3" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
                <h3>Your Order</h3>
                <table class="shop_table">
                    <thead>
                        <tr>
                            <th class="product-name">Product</th>
                            <th class="product-total">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (Cart::instance('cart')->content() as $item)
                            <tr class="cart_item">
                                <td class="product-name">
                                    {{ $item->model->mainTitle }}&nbsp;<?php if($item->options->has('size')){ echo $item->options->size; } ?>
                                    <strong class="product-quantity">×&nbsp;{{ $item->qty }}</strong>
                                </td>
                                <td class="product-total">
                                    <span class="woocommerce-Price-amount amount"><bdi>
                                            <span
                                                class="woocommerce-Price-currencySymbol">EGP</span>{{ $item->subtotal }}</bdi></span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    @if (Session::has('coupon'))
                        <tfoot>
                            <tr class="cart-subtotal">
                                <th>Subtotal</th>
                                <td>
                                    <span class="woocommerce-Price-amount amount"><bdi>
                                            <span class="woocommerce-Price-currencySymbol">EGP</span>{{{ number_format($subtotalAfterDiscount, 2) }}}</bdi></span>
                                </td>
                            <tr class="woocommerce-shipping-totals shipping">
                                <th>Shipping</th>
                                <td data-title="Shipping">
                                    <ul id="shipping_method" class="woocommerce-shipping-methods">
                                        <li>
                                            <input type="hidden" name="shipping_method[0]" data-index="0"
                                                id="shipping_method_0_free_shipping7" value="free_shipping:7"
                                                class="shipping_method" /><label
                                                for="shipping_method_0_free_shipping7">25 EGP</label>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                            </tr>
                            <tr class="cart-discount coupon-free">
                                <th>Coupon:  {{ Session::get('coupon')['code'] }}</th>
                                <td>
                                    <a href="#" wire:click.prevent="removeCoupon" class="woocommerce-remove-coupon">[Remove]</a>
                                     @if(Session::get('coupon')['type'] == 'fixed' )
                                    {{ Session::get('coupon')['value'] }} EGP
                                    @else
                                    {{ Session::get('coupon')['value'] }} %
                                    @endif
                                </td>
                            </tr>
                            <tr class="order-total">
                                <th>Total</th>
                                <td>
                                    <strong><span class="woocommerce-Price-amount amount"><bdi><span
                                                    class="woocommerce-Price-currencySymbol">EGP</span>{{ number_format($totalAfterDiscount, 2) }}</bdi></span></strong>
                                </td>
                            </tr>
                        </tfoot>
                    @else
                        <tfoot>
                            <tr class="cart-subtotal">
                                <th>Subtotal</th>
                                <td>
                                    <span class="woocommerce-Price-amount amount"><bdi>
                                            <span
                                                class="woocommerce-Price-currencySymbol">EGP</span>{{ Cart::instance('cart')->subTotal() }}</bdi></span>
                                </td>
                            <tr class="woocommerce-shipping-totals shipping">
                                <th>Shipping</th>
                                <td data-title="Shipping">
                                    <ul id="shipping_method" class="woocommerce-shipping-methods">
                                        <li>
                                            <input type="hidden" name="shipping_method[0]" data-index="0"
                                                id="shipping_method_0_free_shipping7" value="free_shipping:7"
                                                class="shipping_method" /><label
                                                for="shipping_method_0_free_shipping7">25
                                                EGP</label>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                            </tr>
                            <tr class="order-total">
                                <th>Total</th>
                                <td>
                                    <strong><span class="woocommerce-Price-amount amount"><bdi><span
                                                    class="woocommerce-Price-currencySymbol">EGP</span>{{  Cart::instance('cart')->subtotal() + 25 }}</bdi></span></strong>
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>

                <div class="pop">
                    <div class="poupup" id="Popup">
                        <img src="./image/404-tick.png" alt="img">
                        <h2>Thank You!</h2>
                        <p>Your order has been successfully registered, order number #225 <br> <br> Thanks.</p>
                        <a href="./index.html"><button type="button" onclick="cloesPoup()">ok</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
