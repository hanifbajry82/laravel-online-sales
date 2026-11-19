@extends('layouts.admin')

@section('title', 'Ekspedisi')

@section('content')
    <h1>Layanan Ekspedisi</h1>

    <div class="card">
        <form method="POST" action="{{ route('admin.shipping.store') }}">
            @csrf

            <div class="row">
                <label>
                    Kurir
                    <input class="input" type="text" name="courier" value="{{ old('courier') }}" required>
                </label>

                <label>
                    Layanan
                    <input class="input" type="text" name="service" value="{{ old('service') }}" required>
                </label>

                <label>
                    Estimasi
                    <input class="input" type="text" name="eta" value="{{ old('eta') }}">
                </label>

                <label>
                    Biaya
                    <input
                        class="input"
                        type="number"
                        step="0.01"
                        min="0"
                        name="cost"
                        value="{{ old('cost') }}"
                        required
                    >
                </label>

                <label>
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                    Aktif
                </label>

                <button class="btn" type="submit">Tambah</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Kurir</th>
                        <th>Layanan</th>
                        <th>ETA</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $service->courier }}</td>
                            <td>{{ $service->service }}</td>
                            <td>{{ $service->eta ?? '-' }}</td>
                            <td>Rp{{ number_format($service->cost, 2, ',', '.') }}</td>
                            <td>{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <details>
                                    <summary>Ubah layanan</summary>
                                    <form
                                        style="display: block; min-width: 260px;"
                                        method="POST"
                                        action="{{ route('admin.shipping.update', $service) }}"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <label>
                                            Kurir
                                            <input type="text" name="courier" value="{{ $service->courier }}" required>
                                        </label>

                                        <label>
                                            Layanan
                                            <input type="text" name="service" value="{{ $service->service }}" required>
                                        </label>

                                        <label>
                                            Estimasi
                                            <input type="text" name="eta" value="{{ $service->eta }}">
                                        </label>

                                        <label>
                                            Biaya
                                            <input
                                                type="number"
                                                min="0"
                                                step="0.01"
                                                name="cost"
                                                value="{{ $service->cost }}"
                                                required
                                            >
                                        </label>

                                        <label>
                                            <input type="checkbox" name="is_active" value="1" @checked($service->is_active)>
                                            Aktif
                                        </label>

                                        <button class="btn" type="submit">Simpan Perubahan</button>
                                    </form>
                                </details>

                                <form method="POST" action="{{ route('admin.shipping.destroy', $service) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Nonaktifkan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada layanan ekspedisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection