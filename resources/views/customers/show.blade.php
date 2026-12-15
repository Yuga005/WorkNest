<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Details - WorkNest</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>Customer Details</h2>

            <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                Back to Customers
            </a>

        </div>

        <div class="card shadow-sm">

            <div class="card-header">
                Customer Information
            </div>

            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Customer ID:</div>
                    <div class="col-md-9">{{ $customer->id }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Name:</div>
                    <div class="col-md-9">{{ $customer->name }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Email:</div>
                    <div class="col-md-9">{{ $customer->email }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Mobile:</div>
                    <div class="col-md-9">{{ $customer->mobile ?: 'Not available' }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Status:</div>
                    <div class="col-md-9">{{ $customer->status }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Created At:</div>
                    <div class="col-md-9">{{ $customer->created_at->format('d-m-Y h:i A') }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Last Updated:</div>
                    <div class="col-md-9">{{ $customer->updated_at->format('d-m-Y h:i A') }}</div>
                </div>

            </div>

        </div>

    </div>

</body>

</html>