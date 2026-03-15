<style>
    .orders {
        padding-top: 120px;
        text-align: center;
    }

    .orders a {
        color: var(--main-color);
    }

    .orders h2 {
        font-size: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        padding: 10px;
        color: #f2f2f2;
        background-color: var(--main-color-alt);
    }

    td {
        padding: 20px 5px;
        border-bottom: 1px solid #ddd;
    }

    td span {
        background-color: #ccc;
        padding: 10px;
        border-radius: 20px;
        font-size: 14px;
    }

</style>
<div class="orders">
@if ($orders->count() > 0)
<div class="container">
    <div class="header">
        <h2>My Orders</h2>
    </div>
    <table>
        <tr>
            <th>Order</th>
            <th>Date</th>
            <th>Status</th>
            <th>Total</th>
            <th>Actions</th>
        </tr>
        @foreach ($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <td>{{ $order->status }}</td>
                <td>{{ $order->total }} EGP </td>
                <td><a href="{{ route('user.orderdetails',$order->id) }}"><span>View <i class="fa-solid fa-eye"></i></span></a></td>
            </tr>
        @endforeach
    </table>
</div>
@else
<div class="container">
    <h1> You Don't Have Orders</h1>
</div>
@endif

</div>
