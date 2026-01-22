@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-lg border-0 rounded-lg mb-4">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                    <h4 class="mb-0"><i class="fas fa-list mr-2"></i>Daftar Transaksi</h4>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm shadow-sm"><i class="fas fa-arrow-left mr-1"></i> Dashboard</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.transactions.search') }}" method="GET" class="form-inline mb-4">
                        <div class="form-group mx-sm-3 mb-2">
                            <input type="email" class="form-control form-control-lg" name="email" placeholder="Masukkan email" value="{{ $email ?? '' }}" style="border-radius: 2rem; min-width: 250px;">
                        </div>
                        <button type="submit" class="btn btn-gradient-booking mb-2 ml-2"><i class="fas fa-search mr-1"></i> Cari</button>
                    </form>
                    <div class="table-responsive" style="overflow-x:auto;">
                        <table class="table table-hover table-borderless align-middle" style="border-radius: 1rem; overflow: hidden;">
                            <thead class="thead-light">
                                <tr style="background: #f8f9fc;">
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr style="background: white; box-shadow: 0 2px 8px rgba(67,233,123,0.04);">
                                    <td><span class="font-weight-bold text-primary">{{ $transaction->id }}</span></td>
                                    <td>{{ $transaction->name }}</td>
                                    <td>{{ $transaction->email }}</td>
                                    <td><span class="badge badge-date">{{ $transaction->start_date }}<br>-<br>{{ $transaction->end_date }}</span></td>
                                    <td><span class="text-success font-weight-bold">Rp {{ number_format($transaction->total_price) }}</span></td>
                                    <td>
                                        @if($transaction->status === 'paid')
                                            <span class="badge badge-success-custom">Lunas</span>
                                        @elseif($transaction->status === 'pending')
                                            <span class="badge badge-warning-custom">Menunggu</span>
                                        @else
                                            <span class="badge badge-danger-custom">Batal</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm shadow-sm px-3" data-toggle="modal" data-target="#detailModal{{ $transaction->id }}">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Tidak ada transaksi ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 d-flex justify-content-center pagination-container">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Move all modals here, after the table -->
@foreach($transactions as $transaction)
<div class="modal fade" id="detailModal{{ $transaction->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                <h5 class="modal-title">Detail Transaksi #{{ $transaction->id }}</h5>
                <button type="button" class="close" data-dismiss="modal" style="color: white;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Nama:</strong> {{ $transaction->name }}</p>
                        <p><strong>Email:</strong> {{ $transaction->email }}</p>
                        <p><strong>NIK:</strong> {{ $transaction->nik }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Tanggal:</strong> {{ $transaction->start_date }} - {{ $transaction->end_date }}</p>
                        <p><strong>Status:</strong>
                            @if($transaction->status === 'paid')
                                <span class="badge badge-success-custom">Lunas</span>
                            @elseif($transaction->status === 'pending')
                                <span class="badge badge-warning-custom">Menunggu</span>
                            @else
                                <span class="badge badge-danger-custom">Batal</span>
                            @endif
                        </p>
                    </div>
                </div>
                <table class="table table-bordered rounded">
                    <thead class="thead-light">
                        <tr>
                            <th>Fasilitas</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->details as $detail)
                        <tr>
                            <td>{{ $detail->destination->title }}</td>
                            <td>{{ $detail->qty }}</td>
                            <td>Rp {{ number_format($detail->price) }}</td>
                            <td>Rp {{ number_format($detail->subtotal) }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total:</strong></td>
                            <td><strong>Rp {{ number_format($transaction->total_price) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
.btn-gradient-booking {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
    border: none;
    border-radius: 2rem;
    padding: 0.5rem 1.5rem;
    font-weight: 500;
    transition: background 0.3s, box-shadow 0.3s;
}
.btn-gradient-booking:hover {
    background: linear-gradient(135deg, #38f9d7 0%, #43e97b 100%);
    color: white;
    box-shadow: 0 4px 16px rgba(67, 233, 123, 0.15);
}
.card {
    border-radius: 1rem;
    box-shadow: 0 4px 24px rgba(67, 233, 123, 0.08);
    border: none;
    animation: fadeIn 0.5s;
}
.table {
    border-radius: 1rem;
    overflow: hidden;
    background: white;
}
.table thead th {
    border-top: none;
    color: #43e97b;
    font-weight: 600;
    background: #f8f9fc;
}
.badge-success-custom {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
    font-weight: 500;
    border-radius: 1rem;
    padding: 0.5em 1em;
}
.badge-warning-custom {
    background: linear-gradient(135deg, #f6c23e 0%, #f9d423 100%);
    color: #856404;
    font-weight: 500;
    border-radius: 1rem;
    padding: 0.5em 1em;
}
.badge-danger-custom {
    background: linear-gradient(135deg, #ff5858 0%, #f09819 100%);
    color: white;
    font-weight: 500;
    border-radius: 1rem;
    padding: 0.5em 1em;
}
.badge-date {
    background: #e3fcec;
    color: #43e97b;
    border-radius: 1rem;
    padding: 0.3em 0.8em;
    font-size: 0.95em;
    font-weight: 500;
    display: inline-block;
    min-width: 90px;
}
.modal-content {
    border-radius: 1rem;
    border: none;
    box-shadow: 0 8px 32px rgba(67, 233, 123, 0.15);
}
.modal-header {
    border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
    border-bottom: none;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.pagination {
    border-radius: 2rem;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(67, 233, 123, 0.08);
}
.pagination .page-item .page-link {
    color: #43e97b;
    border: none;
    background: #f8f9fc;
    margin: 0 2px;
    border-radius: 2rem;
    transition: background 0.2s, color 0.2s;
}
.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
    font-weight: 600;
}
.pagination .page-link:focus {
    box-shadow: none;
}
.card-body {
    margin-bottom: 2.5rem;
}
.pagination-container {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 1rem;
}
</style>
@endsection