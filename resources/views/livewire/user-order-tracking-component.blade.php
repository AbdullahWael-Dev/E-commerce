<div class="track">
    <div class="container">
        <div class="form">
            <h2>CHECK YOUR ORDER
            </h2>
            <p>CHECK YOUR ORDER
                Enter your order number below to access your order details.</p>
            <form wire:submit.prevent="searchOrder">
                <input type="text" wire:model="orderId" placeholder="Order Number" required>
                
                <br>
                <button type="submit">Submit <i class="fa-solid fa-arrow-right-long"></i></button>
            </form>
    </div>
</div>
