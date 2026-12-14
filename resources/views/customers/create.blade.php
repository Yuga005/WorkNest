<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Customer - WorkNest</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

    <div class="container mt-4">

        <h2 class="mb-4">Add New Customer</h2>

        <div class="card shadow-sm">

            <div class="card-header">
                Customer Information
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
                <form action="{{ route('customers.store') }}" method="POST">
                  @csrf
                    <div class="mb-3">
                        <label class="form-label">Customer Name</label>
                        <input name="name" type="text" class="form-control" placeholder="Enter customer name" value="{{ old('name') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input name="email" type="email" class="form-control" placeholder="Enter email address" value="{{ old('email') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input name="mobile" type="text" class="form-control" placeholder="Enter phone number" value="{{ old('mobile') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active"{{ old('status','Active') == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Pending" {{ old('status')=='Pending' ? 'selected':'' }}>Pending</option>
                            <option value="Inactive" {{ old('status')=='Inactive' ? 'selected':'' }}>Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Save Customer
                    </button>

                    <a href="/customers" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

</body>
</html>