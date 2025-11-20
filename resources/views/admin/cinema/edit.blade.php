@extends('templates.app')

@section('content')
    @if( Session::get('error'))
        <small class="alert alert-danger">{{Session::get('error')}}</small>
    @endif

    <div class="mt-5 w-75 d-block m-auto">
        <nav data-mdb-navbar-init class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.cinema.index')}}">Cinema</a></li>
                    <li class="breadcrumb-item"><a href="{{route('admin.cinema.index')}}">data</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><a href="#">Tambah</a></li>
                </ol>
                </nav>
            </div>
        </nav>
    </div>

    <div class="card w-75 mx-auto my-3 p-4">
        <h5 class="text-center my-3">Data untuk bioskop</h5>
        <form action="{{ route('admin.cinema.update', $cinemas->id )}}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama Bioskop</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                id="name" name="name" value="{{$cinemas->name}}">
                @error('name') <small class="text-danger">{{$message}}</small> @enderror
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Detail Lokasi</label>
                <textarea class="form-control @error('location') is-invalid @enderror" id="location"
                name="location" cols="30" rows="5">{{$cinemas->name}}</textarea>
                @error('location') <small class="text-danger">{{$message}}</small> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Edit</button>
        </form>
    </div>
@endsection
