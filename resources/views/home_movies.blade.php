@extends('templates.app')

@section('content')
    <div class="container my-5 me-5">
        {{-- form search gunakan method GET karna formnya manggil data bukan simpan data, actionnya kosong untuk diarahkan ke proses yg sama --}}
        <form action="" method="GET">
            {{-- csrf untuk keamanan --}}
            @csrf
            <div class="row">
                <div class="col-10">
                    <input type="text" name="search_movie" placeholder="Cari Film Disini.." id="" class="form-control" style="border-radius: 90px ">
                </div>
                <div class="col-2">
                    <button type="submit" style="border-radius: 90px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); color: #000; padding: 0.375rem 0.75rem;"><i class="fa-solid fa-search"></i></button>
                </div>
            </div>
        </form>
        <div class="mt-3 d-flex justify-content-center gap-2">
            @foreach ($movies as $movie)
                <div class="card shadow-sm" style="width: 18rem;">
                    <img src="{{ asset('storage/' . $movie['poster']) }}" class="card-img-top"
                        style="height: 350px; object-fit: cover;" alt="{{ $movie['poster'] }}" />
                    <div class="card-body d-flex text-center p-2" style="padding: 0 !important">
                        <a href="{{ route('schedules.detail', $movie['id']) }}"
                            class="btn btn-primary text-warning fw-bold rounded px-4 py-2 w-100">
                            <i class="fa-solid fa-ticket me-2"></i>Beli Tiket
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
