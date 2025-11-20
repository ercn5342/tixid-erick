@extends('templates.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show alert-top-right"role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif

    @if (Session::get('error'))
        <small class="alert alert-danger">{{ Session::get('error') }}</small>
    @endif

    <div class="container mt-3">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success me-2">Tambah Data</a>
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-secondary">Data Sampah</a>
        </div>

        <h5 class="mt-3">Data File</h5>
        <table class="table my-3 table-bordered" id="moviesTable">
            <tr>
                <th>No</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            {{-- @foreach ($movies as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $item['poster']) }}" width="120px">
                    </td>

                    <td>{{ $item['title'] }}</td>

                    <td>
                        @if ($item['actived'] == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </td>

                    <td class="d-flex justify-content-center gap-2">
                        <button class="btn btn-secondary me-2" onclick="showModal({{ $item }})">
                            Detail
                        </button>
                        <a href="{{ route('admin.movies.update', $item->id) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('admin.movies.delete', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">hapus</button>
                        </form> --}}
                        {{-- jika actived true, maka memunculkan aksi untuk non aktif film --}}
{{--
                        @if ($item->actived == 1)
                            <form action="{{ route('admin.movies.toggle', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-warning">Non Aktif</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach --}}
        </table>

        {{-- Modal --}}

        <div class="modal fade" id="modaldetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modaldetailbody">

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#moviesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.movies.datatables') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'poster_img',
                        name: 'poster_img',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'actived_badge',
                        name: 'actived_badge'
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

        function showModal(item) {
            // console.log(item)
            let image = "{{ asset('storage') }}/" + item.poster;
            let content = `
            <ol>
                <div class="d-block mx-auto my-2">
                    <img src="${image}" width="120px">
                </div>

                <li>Judul: ${item.title}</li>
                <li>Durasi: ${item.duration}</li>
                <li>Genre: ${item.genre}</li>
                <li>Sutradara: ${item.director}</li>
                <li>Rating Usia: ${item.age_rating}+</li>
                <li>Sinopsis: ${item.description}</li>

            </ol>
            `

            document.querySelector('#modaldetailbody').innerHTML = content;

            new bootstrap.Modal(document.querySelector('#modaldetail')).show()
        }
    </script>
@endpush
