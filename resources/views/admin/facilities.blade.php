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
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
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
                        <a class="nav-link active" href="{{ route('admin.facilities') }}">
                            <i class="fas fa-swimming-pool mr-2"></i>
                            Facilities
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
                <h1 class="h2">Facilities Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="{{ route('destinations.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i>Add New Facility
                    </a>
                </div>
            </div>

            <!-- Facilities List -->
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($facilities as $facility)
                                <tr>
                                    <td>{{ $facility->title }}</td>
                                    <td>Rp {{ number_format($facility->price) }}</td>
                                    <td>
                                        @if($facility->status === 'active')
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('destinations.edit', $facility->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('destinations.destroy', $facility->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this facility?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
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
</style>
@endsection