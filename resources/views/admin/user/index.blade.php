@extends('templates.app')

@section('content')
@if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show alert-top-right"role="alert">
            {{Session::get('success')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
@endif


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
            <a href="{{ route('admin.user.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{route('admin.user.create')}}" class="btn btn-success me-2">Tambah Data</a>
            <a href="{{ route('admin.user.trash') }}" class="btn btn-secondary ">Data Sampah</a>
        </div>
        <h5>Bioskop</h5>
    </div>

    <table class="table my-3 table-bordered" id="userTable">
        <tr>
            <th class="text-center">No</th>
            <th class="text-center">Nama</th>
            <th class="text-center">Email</th>
            <th class="text-center">Role</th>
            <th class="text-center">Aksi</th>
        </tr>

        {{-- @foreach ($users as $key => $user)
            <tr>
                <td class="text-center">{{$key + 1}}</td>
                <td>{{$user->name}}</td>
                <td>{{$user->email}}</td>
                <td style="text-align: center;">
                    @if($user->role === 'admin')
                        <span class="badge bg-info">admin</span>
                    @elseif($user->role === 'staff')
                        <span class="badge bg-success">staff</span>
                    @else
                        <span class="badge bg-secondary">{{ $user->role }}</span>
                    @endif
                </td>
                <td class="d-flex justify-content-center gap-2">

                <a href="{{route('admin.user.edit', $user->id )}}" class="btn btn-info">edit</a>
                <form action="{{route('admin.user.delete', $user->id )}}" method="POST">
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
            $('#userTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.user.datatables') }}",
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
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'role',
                        name: 'role'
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

