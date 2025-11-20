{{-- memanggil file template --}}
@extends('templates.app')

{{-- mengisi yield --}}
@section('content')
    @if (Session::get('success'))
        {{-- Auth::User() : mengambil data pengguna yang log in --}}
        {{-- format : Auth::User column_di_fillable --}}
        <alert class="alert alert-success w-100">{{ Session::get('success') }}<b>Selamat datang
                {{ Auth::user()->name }}</b></alert>
    @endif

    @if (Session::get('logout'))
        {{-- Auth::User() : mengambil data pengguna yang log in --}}
        {{-- format : Auth::User column_di_fillable --}}
        <alert class="alert alert-warning w-100">{{ Session::get('logout') }}<b> Logout Berhasil</b></alert>
    @endif


    <div class="dropdown">
        <button class="btn btn-light w-100 dropdown-toggle d-flex align-items-center" type="button" id="dropdownMenuButton"
            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
            <i class="fa-solid fa-location-dot me-2"></i> Bogor
        </button>
        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
        </ul>
    </div>

    <div id="carouselExampleControls" style="height:400px;" class="carousel slide" data-mdb-ride="carousel"
        data-mdb-carousel-init>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://static.republika.co.id/uploads/member/images/news/Main-Poster-Film-Gampang-Cuan-Landscape-Besar-2429488530.jpeg"
                    style="height:400px;" class="d-block w-100" alt="Wild Landscape" />
            </div>
            <div class="carousel-item">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRKsdBEuvp9leZwvQ5W3kC_ONzsYLhrMqCoBw&s"
                    style="height:400px;" class="d-block w-100" alt="Camera" />
            </div>
            <div class="carousel-item">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTmysCwY85Vb8OgT1X4uUXuPbbt-xlKPHqC7Q&s"
                    style="height:400px;" class="d-block w-100" alt="Exotic Fruits" />
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselExampleControls"
            data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselExampleControls"
            data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="d-flex justify-content-between container mt-4">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-clapperboard"></i>
            <h5 class="mt-2">Sedang Tayang</h5>
        </div>
        <div>
            <a href="{{ route('movies.all') }}" class="btn btn-warning rounded-pill">Semua</a>
        </div>
    </div>
    <div class="d-flex gap-2 container">
        <button type="button" class="btn btn-outline-primary rounded-pill" data-mdb-ripple-init
            data-mdb-ripple-color="dark">Semua Film</button>
        <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init
            data-mdb-ripple-color="dark">XXI</button>
        <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init
            data-mdb-ripple-color="dark">Cinepolis</button>
        <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init
            data-mdb-ripple-color="dark">IMAX</button>
    </div>

    <div class="mt-3 d-flex justify-content-center container gap-3">
        @foreach ($movies as $movie)
            <div class="card shadow-sm" style="width: 16rem;">
                <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top" alt="{{ $movie->title }}"
                    style="height: 300px; object-fit: cover" />
                <div class="card-body text-center p-2" style="padding: 0 !important;">
                    <p class="card-text text-center bg-primary py-2"><a href="{{ route('schedules.detail', $movie['id']) }}"
                            class="text-warning"><b>Beli Tiket</b></a></p>
                </div>
            </div>
        @endforeach
    </div>

    <footer class="bg-body-tertiary text-center text-lg-start">
        <!-- Copyright -->
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2025 TIXID:
            <a class="text-body" href="https://mdbootstrap.com/">MDBootstrap.com</a>
        </div>
        <!-- Copyright -->
    </footer>
@endsection
