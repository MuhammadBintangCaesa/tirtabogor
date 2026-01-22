@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-none d-md-block bg-white sidebar shadow-sm" style="min-height: 100vh; position: fixed; left: 0; top: 0;">
            <div class="sidebar-sticky pt-4">
                <div class="text-center mb-4">
                    <i class="fas fa-user-shield" style="font-size: 48px; color: #43e97b;"></i>
                    <h5 class="text-dark mb-1">{{ Auth::user()->name }}</h5>
                    <span class="badge badge-success">Administrator</span>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt mr-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.transactions') }}">
                            <i class="fas fa-list mr-2"></i>
                            Transactions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.facilities') }}">
                            <i class="fas fa-swimming-pool mr-2"></i>
                            Facilities
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.users') }}">
                            <i class="fas fa-users mr-2"></i>
                            Users
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main role="main" class="col-md-10 ml-sm-auto px-4" style="margin-left: 16.666667%;">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group mr-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                            <i class="fas fa-print mr-2"></i>Print Report
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportToExcel()">
                            <i class="fas fa-file-excel mr-2"></i>Export
                        </button>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
                        <i class="fas fa-calendar mr-2"></i>
                        This week
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2" style="border-left: 4px solid #43e97b;">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Transactions</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTransactions }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2" style="border-left: 4px solid #38f9d7;">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Revenue</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalRevenue) }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2" style="border-left: 4px solid #4e73df;">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Pending Payments</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingPayments }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2" style="border-left: 4px solid #f6c23e;">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Successful Payments</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $successfulPayments }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Form -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Search Transactions</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.transactions.search') }}" method="GET" class="form-inline">
                        <div class="form-group mx-sm-3 mb-2">
                            <input type="email" class="form-control" name="email" placeholder="Enter email address">
                        </div>
                        <button type="submit" class="btn btn-primary mb-2">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                    </form>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Transactions</h6>
                    <a href="{{ route('admin.transactions') }}" class="btn btn-sm btn-primary">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Booking Code</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->booking_code }}</td>
                                    <td>{{ $transaction->name }}</td>
                                    <td>{{ $transaction->created_at->format('d M Y') }}</td>
                                    <td>Rp {{ number_format($transaction->total_price) }}</td>
                                    <td>
                                        @if($transaction->status === 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($transaction->status === 'confirmed')
                                            <span class="badge badge-success">Confirmed</span>
                                        @elseif($transaction->status === 'paid')
                                            <span class="badge badge-success">Lunas</span>
                                        @elseif($transaction->status === 'cancelled')
                                            <span class="badge badge-danger">Cancelled</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($transaction->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#transactionModal{{ $transaction->id }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Transaction Modals -->
@foreach($recentTransactions as $transaction)
<div class="modal fade" id="transactionModal{{ $transaction->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaction Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Booking Code:</strong> {{ $transaction->booking_code }}</p>
                        <p><strong>Customer Name:</strong> {{ $transaction->name }}</p>
                        <p><strong>Email:</strong> {{ $transaction->email }}</p>
                        <p><strong>Phone:</strong> {{ $transaction->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Date:</strong> {{ $transaction->created_at->format('d M Y H:i') }}</p>
                        <p><strong>Status:</strong>
                            @if($transaction->status === 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @elseif($transaction->status === 'confirmed')
                                <span class="badge badge-success">Confirmed</span>
                            @elseif($transaction->status === 'paid')
                                <span class="badge badge-success">Lunas</span>
                            @elseif($transaction->status === 'cancelled')
                                <span class="badge badge-danger">Cancelled</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($transaction->status) }}</span>
                            @endif
                        </p>
                        <p><strong>Total Amount:</strong> Rp {{ number_format($transaction->total_price) }}</p>
                    </div>
                </div>
                <hr>
                <h6>Booked Facilities:</h6>
                <ul>
                    @foreach($transaction->details as $detail)
                    <li>{{ $detail->destination->title }} - Rp {{ number_format($detail->price) }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="modal-footer">
                @if($transaction->status === 'pending')
                <form action="{{ route('booking.confirm', $transaction->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check mr-2"></i>Confirm Payment
                    </button>
                </form>
                @endif
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
.sidebar {
    background: white;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

.sidebar .nav-link {
    color: #333;
    padding: 0.8rem 1rem;
    border-radius: 5px;
    margin: 0.2rem 0;
    transition: all 0.3s ease;
}

.sidebar .nav-link:hover {
    background: rgba(67, 233, 123, 0.1);
    color: #43e97b;
}

.sidebar .nav-link.active {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
}

.sidebar .nav-link i {
    width: 20px;
}

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.card-header {
    background: white;
    border-bottom: 1px solid #eee;
    padding: 1rem 1.5rem;
}

.table th {
    border-top: none;
    background: #f8f9fc;
    color: #4e73df;
    font-weight: 600;
}

.btn-primary {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #38f9d7 0%, #43e97b 100%);
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(67, 233, 123, 0.3);
}

.badge {
    padding: 0.5em 0.8em;
    font-weight: 500;
}

.badge-success {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

.modal-content {
    border-radius: 15px;
    border: none;
}

.modal-header {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
}

.modal-header .close {
    color: white;
    text-shadow: none;
}

.form-control:focus {
    border-color: #43e97b;
    box-shadow: 0 0 0 0.2rem rgba(67, 233, 123, 0.25);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.card {
    animation: fadeIn 0.5s ease-out;
}
</style>

<script>
function exportToExcel() {
    // Implement Excel export functionality
    alert('Export to Excel functionality will be implemented here');
}
</script>
@endsection
