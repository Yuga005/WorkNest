
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WorkNest Customers</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

    <div class="container mt-4">

        <!-- Page Heading and Add Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="mb-0">Customer Management</h2>

            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                + Add Customer
            </a>

        </div>
<!-- <p>
    Session test: {{ session('success') ?? 'No flash message found' }}
</p> -->
        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
        @endif

        <!-- Customer Count -->
        <p class="text-muted">
            Total Customers: <strong>{{ $totalCustomers }}</strong>
        </p>

        <!-- Customer Table -->
        <div class="card shadow-sm">

            <div class="card-header">
                Customer List
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($customers as $customer)

                                <tr>
                                    <td>{{ $customer->id }}</td>
                                    <td>{{ $customer->name }}</td>
                                    <td>{{ $customer->email ?: 'Email not available' }}</td>
                                    <td>{{ $customer->mobile }}</td>

                                    <td>
                                        @if($customer->status == 'Active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($customer->status == 'Pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
    <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">
        Edit
    </a>
    <form action="{{ route('customers.destroy',$customer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this customer?');">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-sm btn-danger">
        Delete
    </button>
</form>
</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No customers found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
