@extends('templates.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show alert-top-right"role="alert">
            {{Session::get('success')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif

    <div class="container mt-5">

        @if( Session::get('error'))
            <small class="alert alert-danger">{{Session::get('error')}}</small>
        @endif
        <div class="d-flex justify-content-end mb-3">
            <a href="{{route('admin.cinema.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{route('admin.cinema.create')}}" class="btn btn-success me-2">Tambah Data</a>
            <a href="{{ route('admin.cinema.trash') }}" class="btn btn-secondary ">Data Sampah</a>

        </div>
        <h5>Bioskop</h5>
    </div>

    <table class="table my-3 table-bordered" id="cinemaTable">
        <tr>
            <th class="text-center">No</th>
            <th class="text-center">Nama Bioskop</th>
            <th class="text-center">Lokasi</th>
            <th class="text-center">Aksi</th>
        </tr>

        {{-- @foreach ($cinemas as $key => $cinema)
            <tr>
                <td class="text-center">{{$key + 1}}</td>
                <td>{{$cinema->name}}</td>
                <td>{{$cinema->location}}</td>
                <td class="d-flex justify-content-center gap-2">

                    <a href="{{route('admin.cinema.edit', $cinema->id )}}" class="btn btn-info">edit</a>
                    <form action="{{route('admin.cinema.delete', $cinema->id )}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">hapus</button>
                </form>
                </td>
            </tr>
        @endforeach --}}
    </table>


@endsection

@push('script')
    <script>
        $(function() {
            $('#cinemaTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.cinema.datatables') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'location',
                        name: 'location'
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
