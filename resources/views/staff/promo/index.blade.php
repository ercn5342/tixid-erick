@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promo.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('staff.promo.create') }}" class="btn btn-success me-2">Tambah Data</a>
            <a href="{{ route('staff.promo.trash') }}" class="btn btn-secondary">Data Sampah</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="promoTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Promo</th>
                        <th>Diskon</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @foreach ($promos as $key => $item)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td>{{ $item->promo_code }}</td>
                            <td>{{ $item->discount }}</td>
                            <td>{{ $item->type }}</td>
                            <td class="text-center">
                                @if ($item->actived == 1)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Non-aktif</span>
                                @endif
                            </td>
                            <td class="d-flex justify-content-center mt-2 gap-2">
                                <a href="{{ route('staff.promo.edit', $item->id) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('staff.promo.delete', $item->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach --}}
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#promoTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('staff.promo.datatables') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'promo_code',
                        name: 'promo_code'
                    },
                    {
                        data: 'discount',
                        name: 'discount'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        });

    </script>
@endpush

