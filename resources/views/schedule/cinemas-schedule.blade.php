@extends('templates.app')

@section('content')
    <div class="container my-5 card">

        <div class="card-body">
            {{-- karena data schedule diambil dari get() dan data cinema bisa lebih dari 1 jadi ambilnya dari 1 saja
            pake data index ke 0 --}}
            <i class="fa-solid fa-location-dot me-3"></i> {{ $schedules[0]['cinema']['location'] }}
            <hr>
            @foreach ($schedules as $schedule)
                <div class="my-2">
                    <div class="d-flex">
                        <div style="width: 150px; height: 200px">
                            <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}" alt="Poster"
                                class="w-100 rounded">
                        </div>

                        <div class="ms-5 mt-5">
                            <h5 class="fw-bold">{{ $schedule['movie']['title'] }}</h5>
                            <table class="table tableborderless table-sm">

                                <tr>
                                    <td>
                                        <b class="text-secondary">Genre</b>
                                    </td>
                                    <td class="ps-3">{{ $schedule['movie']['genre'] }}</td>
                                </tr>

                                <tr>
                                    <td>
                                        <b class="text-secondary">Durasi</b>
                                    </td>
                                    <td class="ps-3">{{ $schedule['movie']['duration'] }}</td>
                                </tr>

                                <tr>
                                    <td>
                                        <b class="text-secondary">Sutradara</b>
                                    </td>
                                    <td class="ps-3">{{ $schedule['movie']['director'] }}</td>
                                </tr>

                                <tr>
                                    <td>
                                        <b class="text-secondary">Rating Usia</b>
                                    </td>
                                    <td class="ps-3"><span class="badge bg-danger">{{ $schedule['movie']['age_rating'] }}+
                                        </span></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-end">
                            <div>
                                <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="tab-content d-flex justify-content-center">

            @foreach ($schedules as $schedule)
                <div class="w-75 p-3">
                    <div class="d-flex justify-content beetween align-items-center mb-2">
                        <h5 class="ms-3">{{ $schedule['cinema']['name'] }}</h5>
                        <span>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex">
                        <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>
                    </div>
                    <div class="d-flex gap-3 ps-3 my-2">
                        @foreach ($schedule['hours'] as $index => $hours)
                            {{-- bentuknya array jadi ga perlu key untuk akses --}}
                            {{-- this -> utk mengirimkan elemen html ke js --}}
                            <button class="btn btn-outline-secondary"
                                onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)">{{ $hours }}</button>
                        @endforeach
                    </div>
                </div>
                <hr>
            @endforeach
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


                const url = "{{ route('schedule.seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}".replace(
                    ":scheduleId",
                    scheduleId).replace(":hourId", hourId);

                btnTiket.href = url;
            }
        </script>
    @endpush
@endsection
