
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

    <h1>Dashboard</h1>

    <!-- Ringkasan statistik -->
    <div class="grid">

        <!-- Jumlah produk -->
        <div class="card">
            <strong>{{ $productCount }}</strong>
            <br>
            Produk
        </div>

        <!-- Jumlah produk dengan stok rendah -->
        <div class="card">
            <strong>{{ $lowStockCount }}</strong>
            <br>
            Stok <= 5
        </div>

        <!-- Jumlah pesanan pending -->
        <div class="card">
            <strong>{{ $pendingOrderCount }}</strong>
            <br>
            Pesanan Pending
        </div>

        <!-- Total penjualan hari ini -->
        <div class="card">
            <strong>
                Rp{{ number_format($todaySales, 2, ',', '.') }}
            </strong>
            <br>
            Penjualan Hari Ini
        </div>

    </div>

    <!-- Tabel transaksi terbaru -->
    <div class="card">

        <h3>Transaksi Terbaru</h3>

        <div class="table-scroll">

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($latestOrders as $order)
                        <tr>
                            <td>{{ $order->code }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>
                                Rp{{ number_format($order->grand_total, 2, ',', '.') }}
                            </td>
                            <td>{{ $order->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>

@endsection
