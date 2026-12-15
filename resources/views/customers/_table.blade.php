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
                        <td>{{ $customers->firstItem() + $loop->index }}</td>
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
                            <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-sm btn-info">
                                View
                            </a>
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
            <div class="mt-3">
                {{ $customers->links() }}
            </div>
        </div>

    </div>

</div>