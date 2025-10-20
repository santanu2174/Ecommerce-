@extends('admin.layout.layout')
@section('content')
<div class="container mt-4">
    <div class="row mb-2">
        <div class="col-md-6">
            <h4 class="fw-bold">Orders Grouped by Order ID</h4>
        </div>
        <div class="col-md-6 text-end">
            <div id="ordersTable_filter"></div>
        </div>
    </div>
    <table class="table table-bordered table-striped align-middle" id="ordersTable">
        <thead class="table-light">
            <tr>
                <th>Order ID</th>
                <th>User Name</th>
                <th>Products</th>
                <th>Address</th>
                <th>Payment Amount</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($orders as $orderId => $orderGroup)
            <tr>
                <td>{{ $orderId }}</td>
                <td>{{ $orderGroup[0]->user_name }}</td>
                <td>
                    <ul class="mb-0">
                    @foreach($orderGroup as $order)
                        <li>{{ $order->product_name }} <span class="badge bg-secondary">Qty: {{ $order->quantity }}</span></li>
                    @endforeach
                    </ul>
                </td>
                <td>{{ $orderGroup[0]->address }}</td>
                <td>{{ $orderGroup[0]->payment_amount }}</td>
                <td>{{ $orderGroup[0]->payment_status }}</td>
                <td class="text-center">
                    <a href="{{ route('admin.orders.view', $orderId) }}" class="btn btn-sm btn-outline-primary me-1" title="View"><i class="fa fa-eye"></i></a>
                    <a href="{{ route('admin.orders.edit', $orderId) }}" class="btn btn-sm btn-outline-info me-1" title="Edit"><i class="fa fa-edit"></i></a>
                    <a href="{{ route('admin.orders.delete', $orderId) }}" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-2">
        <span>Showing 1 to {{ count($orders) }} of {{ count($orders) }} entries</span>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#ordersTable').DataTable({
            "pagingType": "simple",
            "language": {
                "search": "Search:",
                "paginate": {
                    "previous": "Previous",
                    "next": "Next"
                }
            }
        });
    });
</script>
@endsection
