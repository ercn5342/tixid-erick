@extends('templates.app')

@section('content')
    <div class="container pt-5">

        <div class="w-75 d-block m-auto">
            <div class="d-flex">
                <div style="width: 150px; height: 200px">
                    <img src="{{ asset('storage/' . $movie['poster']) }}" alt="Poster" class="w-100 rounded">
                </div>

                <div class="ms-5 mt-5">
                    <h5 class="fw-bold">{{ $movie['title'] }}</h5>
                    <table class="table tableborderless table-sm">

                        <tr>
                            <td>
                                <b class="text-secondary">Genre</b>
                            </td>
                            <td class="ps-3">{{ $movie['genre'] }}</td>
                        </tr>

                        <tr>
                            <td>
                                <b class="text-secondary">Durasi</b>
                            </td>
                            <td class="ps-3">{{ $movie['duration'] }}</td>
                        </tr>

                        <tr>
                            <td>
                                <b class="text-secondary">Sutradara</b>
                            </td>
                            <td class="ps-3">{{ $movie['director'] }}</td>
                        </tr>

                        <tr>
                            <td>
                                <b class="text-secondary">Rating Usia</b>
                            </td>
                            <td class="ps-3"><span class="badge bg-danger">{{ $movie['age_rating'] }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center flex-column align-items-center">
            @php

                if (request()->get('price')) {
                    $activeTab = true;
                    if (request()->get('price') == 'ASC') {
                        $typePrice = 'DESC';
                    } else {
                        $typePrice = 'ASC';
                    }
                } else {
                    $activeTab = false;
                    $typePrice = 'ASC';
                }

                if (request()->get('cinema')) {
                    $activeTab = true;
                    if (request()->get('cinema') == 'ASC') {
                        $typeCinema = 'DESC';
                    } else {
                        $typeCinema = 'ASC';
                    }
                } else {
                    $activeTab = false;
                    $typeCinema = 'ASC';
                }

            @endphp
        </div>

        <ul class="nav nav-underline d-flex justify-content-center">
            <li class="nav-item">
                <button class="nav-link {{ $activeTab == false ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab-synopsis"aria-current="page" href="#">Sinopsis</button>
            </li>
            <li class="nav-item">
                <button class="nav-link {{ $activeTab == true ? 'active' : '' }}" href="#" data-bs-toggle="tab"
                    data-bs-target="#tab-schedule">Jadwal</button>
            </li>
        </ul>

        <div class="tab-content d-flex justify-content-center" id="myTabContent">
            <div class="tab-pane fade {{ $activeTab == false ? 'show active' : '' }}" id="tab-synopsis" role="tabpanel"
                aria-labelledby="home-tab" tabindex="0">{{ $movie->description }}</div>
            <div class="tab-pane fade {{ $activeTab == true ? 'show active' : '' }}" id="tab-schedule" role="tabpanel"
                aria-labelledby="profile-tab" tabindex="0">
                <div class="dropdown mt-2 mb-2">
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton"
                        data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                        Sortir
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <li><a class="dropdown-item" href="?price={{ $typePrice }}">Harga</a></li>
                        <li><a class="dropdown-item" href="?alphabet={{ $typeCinema }}">Alphabet</a></li>
                    </ul>
                </div>
                Jadwal Tayangan
                @foreach ($movie['schedules'] as $schedule)
                    <div class="w-75 p-3">
                        <div class="d-flex justify-content beetween align-items-center mb-2">
                            <h5 class="ms-3">{{ $schedule['cinema']['name'] }}</h5>
                            <span>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex">
                            <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>
                        </div>
                        <div class="d-flex">
                            @foreach ($schedule['hours'] as $index => $hours)
                                {{-- bentuknya array jadi ga perlu key untuk akses --}}
                                {{-- this -> utk mengirimkan elemen html ke js --}}
                                <button class="btn btn-outline-secondary"
                                    onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)">{{ $hours }}</button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="w-75 fixed-bottom btn btn-info bg-light " id="wrapBtn">
        {{-- javascript:void(0) => mengnonaktifkan link --}}
        <a href="javascript:void(0)" id="btnTiket">Beli Tiket</a>
    </div>

    @push('script')
        <script>
            let btnBefore = null;

            function selectedHour(scheduleId, hourId, element) {
                // ada btnBefore (sebelumnya pernah klik btn lain)
                if (btnBefore) {
                    // ubah warna
                    btnBefore.style.background = '';
                    btnBefore.style.color = '';
                    btnBefore.style.borderColor = '';
                }
                // warna biru ke btn yg baru diklik
                element.style.background = '#112646';
                element.style.color = 'white';
                element.style.borderColor = '#112646';

                //update btnBefore element ke element baru

                btnBefore = element;

                const wrapBtn = document.getElementById('wrapBtn');
                const btnTiket = document.getElementById('btnTiket');
                // warna biru di tulisan beli tiket
                wrapBtn.style.background = "#112646";
                // hapus class btn light
                wrapBtn.classList.remove("bg-light");
                // text di href warna putih
                btnTiket.style.color = "white";


                const url = "{{ route('schedule.seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId'] )}}".replace(
                    ":scheduleId",
                    scheduleId).replace(":hourId", hourId);

                btnTiket.href = url;
            }
        </script>
    @endpush
@endsection
