
@extends('layouts.admin')

@section('title', 'Transaksi')

@section('content')

    <h1>Transaksi</h1>

    <!-- Form pencarian dan filter transaksi -->
    <div class="card">

        <form class="row" method="GET">

            <!-- Pencarian berdasarkan kode atau pelanggan -->
            <input
                class="input"
                style="max-width: 280px"
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Kode / pelanggan"
            >

            <!-- Filter berdasarkan status pesanan -->
            <select name="status">
                <option value="">Semua status</option>

                @foreach ([
                    'pending',
                    'confirmed',
                    'processed',
                    'shipped',
                    'completed',
                    'cancelled'
                ] as $status)

                    <option
                        value="{{ $status }}"
                        @selected(request('status') === $status)
                    >
                        {{ ucfirst($status) }}
                    </option>

                @endforeach
            </select>

            <!-- Tombol filter -->
            <button class="btn" type="submit">
                Filter
            </button>

        </form>

    </div>

    <!-- Tabel daftar transaksi -->
    <div class="card">

        <div class="table-scroll">

            <table>

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($orders as $order)

                        <tr>
                            <td>{{ $order->code }}</td>

                            <td>{{ $order->user->name }}</td>

                            <td>
                                {{ $order->ordered_at->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                Rp{{ number_format($order->grand_total, 2, ',', '.') }}
                            </td>

                            <td>
                                {{ strtoupper($order->status) }}
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <!-- Navigasi halaman -->
        {{ $orders->links() }}

    </div>

@endsection
