@extends('templates.app')

@section('content')
    @if (Session::get('error'))
        <small class="alert alert-danger">{{ Session::get('error') }}</small>
    @endif

    <div class="mt-5 w-75 d-block m-auto">
        <nav data-mdb-navbar-init class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.user.index') }}">user</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.user.index') }}">data</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><a href="">Tambah</a></li>
                    </ol>
                </nav>
            </div>
        </nav>
    </div>

    <div class="card w-75 mx-auto my-3 p-4">
        <h5 class="text-center my-3">Data untuk User</h5>
        <form action="{{ route('admin.user.update', $users->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ $users->name }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <!-- MDB Select -->
                <div data-mdb-input-init class="form-outline">
                    <select class="form-select" name="role" required>
                        <option value="" disabled selected>Pilih Role</option>
                        <option value="admin">Admin</option>
                        <option value="staff">staff</option>
                        <option value="user">user</option>
                    </select>
                    <label class="form-label">Role</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Edit</button>
        </form>
    </div>
@endsection
