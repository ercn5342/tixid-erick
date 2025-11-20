@extends('templates.app')

@section('content')

<div class="card w-75 mx-auto my-5 p-4">
    <h5 class="mt-3">Data Film</h5>
    <form action="{{route('admin.movies.update', $movie['id'])}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title"class="form-label">Judul film</label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
            value="{{$movie['title']}}">
            @error('title')
            <small class="text-center">{{$message}}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="genre"class="form-label">Genre</label>
            <input type="text" name="genre" id="genre" class="form-control @error('genre') is-invalid @enderror"
            value="{{$movie['genre']}}">
            @error('genre')
            <small class="text-center textdanger">{{$message}}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="director" class="form-label">Sutradara</label>
            <input type="text" name="director" id="director" class="form-control @error('director') is-invalid @enderror"
            value="{{$movie['director']}}">
            @error('director')
            <small class="text-center">{{$message}}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="duration"class="form-label">Durasi</label>

            <input type="time" name="duration" id="duration" class="form-control @error('duration') is-invalid @enderror"
            value="{{$movie['duration']}}"
            >
            @error('duration')
            <small class="text-center">{{$message}}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="poster" class="form-label">Poster</label>
            <img src="{{ asset('storage/'. $movie['poster'])}}" width="120px" class="d-block mx-auto my-3">
            <input type="file" name="poster" id="poster" class="form-control @error('poster') is-invalid @enderror">
            @error('poster')
            <small class="text-center">{{$message}}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="age_rating" class="form-label">Rating Usia</label>
            <input type="number" name="age_rating" id="age_rating" class="form-control @error('age_rating') is-invalid @enderror"
            value="{{$movie['age_rating']}}">
            @error('age_rating')
            <small class="text-center">{{$message}}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <input type="text" name="description" id="description" class="form-control @error('description') is-invalid @enderror"
            value="{{$movie['description']}}">
            @error('description')
            <small class="text-center">{{$message}}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-info">edit</button>
    </form>
</div>
@endsection
