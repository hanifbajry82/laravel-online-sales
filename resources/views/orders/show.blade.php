@extends('layouts.app')

@section('title', $order->code)

@section('content')
    <h1>Detail Pesanan {{ $order->code }}</h1>

    <div class="card">
        <p>Status: <strong>{{ strtoupper($order->status) }}</strong></p>
        <p>Penerima: {{ $order->recipient_name }} | {{ $order->phone }}</p>
        <p>Alamat: {{ $order->address }}</p>
        <p>
            Pengiriman: {{ $order->shipping_courier }} {{ $order->shipping_service }}
            @if ($order->shipping_eta)
                - {{ $order->shipping_eta }}
            @endif
        </p>
    </div>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>Rp{{ number_format($item->price, 2, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp{{ number_format($item->subtotal, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">Tidak ada item pada pesanan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card" style="margin-top: 16px">
        <p>Subtotal: Rp{{ number_format($order->subtotal, 2, ',', '.') }}</p>
        <p>Ongkir: Rp{{ number_format($order->shipping_cost, 2, ',', '.') }}</p>
        <h3>Total: Rp{{ number_format($order->grand_total, 2, ',', '.') }}</h3>
    </div>
@endsection