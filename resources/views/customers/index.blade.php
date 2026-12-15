<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WorkNest Customers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <form action="{{ route('customers.index') }}" method="GET" class="mb-3" id="customer-filter-form">

            <div class="row g-2">

                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email or mobile"
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>

                        <option value="Active" {{ request('status')=='Active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="Pending" {{ request('status')=='Pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="Inactive" {{ request('status')=='Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('customers.index') }}" class="btn btn-secondary" id="clear-customer-filters">
                        Clear
                    </a>
                </div>

            </div>

        </form>
        <div id="customer-table-container">
            @include('customers._table')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const searchInput = document.querySelector('input[name="search"]');
        const statusFilter = document.querySelector('select[name="status"]');
        const tableContainer = document.getElementById('customer-table-container');

        let searchTimer;
        let currentController = null;

        function fetchCustomers(url = "{{ route('customers.index') }}") {

            if (currentController) {
                currentController.abort();
            }

            currentController = new AbortController();

            const requestUrl = new URL(url, window.location.origin);

            requestUrl.searchParams.set('search', searchInput.value);
            requestUrl.searchParams.set('status', statusFilter.value);

            fetch(requestUrl.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: currentController.signal
            })
                .then(response => response.text())
                .then(html => {
                    tableContainer.innerHTML = html;
                })
                .catch(error => {
                    if (error.name !== 'AbortError') {
                        console.error('Error fetching customers:', error);
                    }
                });
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                fetchCustomers();
            }, 400);
        });

        statusFilter.addEventListener('change', function () {
            fetchCustomers();
        });
        tableContainer.addEventListener('click', function (event) {

            const link = event.target.closest('.pagination a');

            if (!link) {
                return;
            }

            event.preventDefault();

            fetchCustomers(link.href);
        });
        document.getElementById('customer-filter-form').addEventListener('submit', function (event) {

            event.preventDefault();

            fetchCustomers();
        });
        document.getElementById('clear-customer-filters').addEventListener('click', function (event) {

            event.preventDefault();

            searchInput.value = '';
            statusFilter.value = '';

            fetchCustomers();
        });
    </script>
</body>

</html>