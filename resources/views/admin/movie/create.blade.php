@extends('templates.app')

@section('content')
    <div class="card w-75 mx-auto my-5 p-4">
        <h5 class="mt-3">Data Film</h5>
        <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <div class="col-md">
                    <label for="title"class="form-label">Judul film</label>
                    <input type="text" name="title" id="title"
                        class="form-control @error('title') is-invalid @enderror">
                    @error('title')
                        <small class="text-center">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md">
                    <label for="genre"class="form-label">Genre</label>
                    <input type="text" name="genre" id="genre"
                        class="form-control @error('genre') is-invalid @enderror">
                    @error('genre')
                        <small class="text-center textdanger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md">
                    <label for="director" class="form-label">Sutradara</label>
                    <input type="text" name="director" id="director"
                        class="form-control @error('director') is-invalid @enderror">
                    @error('director')
                        <small class="text-center">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md">
                    <label for="duration"class="form-label">Durasi</label>
                    <input type="time" name="duration" id="duration"
                        class="form-control @error('duration') is-invalid @enderror">
                    @error('duration')
                        <small class="text-center">{{ $message }}</small>
                    @enderror
                </div>


            </div>

            <div class="row mb-3">
                <div class="col-md">
                    <label for="poster" class="form-label">Poster</label>
                    <input type="file" name="poster" id="poster"
                        class="form-control @error('poster') is-invalid @enderror">
                    @error('poster')
                        <small class="text-center">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md">
                    <label for="age_rating" class="form-label">Rating Usia</label>
                    <input type="number" name="age_rating" id="age_rating"
                        class="form-control @error('age_rating') is-invalid @enderror">
                    @error('age_rating')
                        <small class="text-center">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea type="text" name="description" id="description"
                    class="form-control @error('description') is-invalid @enderror" cols="30" rows="5">
                </textarea>
                @error('description')
                    <small class="text-center">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-info">Kirim</button>
        </form>
    </div>
@endsection
