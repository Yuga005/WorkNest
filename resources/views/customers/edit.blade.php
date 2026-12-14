
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Customer - WorkNest</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

    <div class="container mt-4">

        <h2 class="mb-4">Edit Customer</h2>

        <div class="card shadow-sm">

            <div class="card-header">
                Update Customer Information
            </div>

            <div class="card-body">
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

               <form action="{{ route('customers.update', $customer->id) }}" method="POST">
    @csrf
    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Customer Name</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $customer->name) }}"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $customer->email) }}"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input
                            type="text"
                            name="mobile"
                            class="form-control"
                            value="{{ old('mobile', $customer->mobile) }}"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select">

                            <option value="Active" {{ old('status', $customer->status) == 'Active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="Pending" {{ old('status', $customer->status) == 'Pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="Inactive" {{ old('status', $customer->status) == 'Inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning">
                        Update Customer
                    </button>

                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

</body>
</html>
