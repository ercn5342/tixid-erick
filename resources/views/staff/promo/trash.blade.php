@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promo.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <h3 class="my-3">Data Sampah Jadwal Tayangan</h3>
        @if (Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show alert-top-right"role="alert">
                {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
            </div>
        @endif

        <table class="table table-bordered">
            <tr>
                <th>No.</th>
                <th>Kode Promo</th>
                <th>Diskon</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            @foreach ($promoTrash as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->promo_code }}</td>
                    <td>{{ $item->discount }}</td>
                    <td>{{ $item->type }}</td>
                    <td>
                        @if ($item->actived == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Non-aktif</span>
                        @endif
                    </td>

                    <td class="d-flex align-items-center">
                        {{-- Tombol Kembalikan --}}
                        <form action="{{ route('staff.promo.restore', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>

                        {{-- Tombol Hapus Permanen --}}
                        <form class="ms-2" action="{{ route('staff.promo.permanent_delete', $item->id) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
