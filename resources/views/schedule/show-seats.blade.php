@extends('templates.app')
@section('content')
    <div class="container my-5">
        <div class="mt-5 card">
            <div class="card-body">
                <div class="d-flex justify-content-beetween align-items-center">
                    <div>
                        <b> {{ $schedule['cinema']['name'] }}</b>
                        <br>
                        <b>{{ now()->translatedFormat('d M') }} | {{ $hour }}</b>
                    </div>
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="alert alert-light my-3">
                    <i class="fa-solid fa-info text-danger my-2"></i>
                    Anak berusia 2 tahun ke atas wajib membeli tiket
                </div>
                <div class="d-flex justify-content-center">
                    <div class="d-flex me-5">
                        <div style="width:20px;height:20px;background:white;"></div>
                        <span class="ms-2">Tersedia</span>
                    </div>
                    <div class="d-flex me-5">
                        <div style="width:20px;height:20px;background:red;"></div>
                        <span class="ms-2">Tidak tersedia</span>
                    </div>
                    <div class="d-flex">
                        <div style="width:20px;height:20px;background:blue;"></div>
                        <span class="ms-2">Pilihanmu</span>
                    </div>

                </div>

                @php
                    $rows = range('A', 'H');
                    $cols = range(1, 18);
                @endphp

                @foreach ($rows as $row)
                    <div class="d-flex justify-content-center mb-2">
                        @foreach ($cols as $col)
                            @if ($col == 7)
                                <div style="width:50px;"></div>
                            @endif

                            @php
                                $seats = $row . '-' . $col;
                            @endphp

                            @if (in_array($seats, $seatsFormat))
                                <div class="d-flex align-items-center justify-content-center mx-2"
                                    style="background:#f6f6f6;color:rgb(0, 0, 0);width:45px;height:45px;border-radius:8px;cursor:pointer;">
                                    <span style="font-size:12px;">{{ $row }}-{{ $col }}</span>
                                </div>
                            @else
                                <div class="d-flex align-items-center justify-content-center mx-2"
                                    style="background:#112646;color:white;width:45px;height:45px;border-radius:8px;cursor:pointer;"
                                    onclick="selectedSeat('{{ $schedule->price }}', '{{ $row }}','{{ $col }}', this)">
                                    <span style="font-size:12px;">{{ $row }}-{{ $col }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endforeach

            </div>

        </div>

    </div>

    <div class="w-100 p-2 bg-light text-center" id="wrapBtn">
        <b class="text-center p-3">LAYAR BIOSKOP</b>
        <div class="row" style="border: 1px solid #d1d1d1">
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Total Harga</p>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Kursi Dipilih</p>
                <h5 id="selectedSeats"></h5>
            </div>
        </div>
        <input type="hidden" name="user_id" id="user_id" value="{{ Auth::user()->id }}">
        <input type="hidden" name="schedule_id" id="schedule_id" value="{{ $schedule->id }}">
        <input type="hidden" name="hours" id="hours" value="{{ $hour }}">


        <div style="color: black; font-weight: bold; cursor:not-allowed;" class="w-100 text-center" id="btnOrder">
            RINGKASAN PEMESANAN
        </div>
    </div>
@endsection

@push('script')
    <script>
        // array data kursi yg sudah dipilih
        let seats = [];
        let totalPrice = 0;

        function selectedSeat(price, row, col, el) {
            // membuat A-1 sesuai row dan col yg dipilih
            let seatItem = row + "-" + col;
            // cek apakah kursi ini uda ada di array seats
            let indexSeat = seats.indexOf(seatItem);
            // jika ada akan muncul index nya jika gaada -1
            if (indexSeat == -1) {
                // kalau gaada simpen kursi yg dipilih ke array
                seats.push(seatItem);
                // kasi warna biru muda ke element yg dipilih
                el.style.background = "#3e85ef";
            } else {
                // kalau ada di array artinya kali ini untuk membatalkan pilihan (klik ke 2 pada kursi)
                seats.splice(indexSeat, 1); // hapus item dari array
                // kembalikan warna ke biru tua
                el.style.background = "#112646";
            }

            // menghitung total harga sesuai kursi yg dipilih
            totalPrice = price * (seats.length); // seats.length : jumlah item array
            let totalPriceEl = document.querySelector("#totalPrice");
            totalPriceEl.innerText = "Rp " + totalPrice;

            // memunculkan daftar kursi yg dipilih
            let selectedSeatsEl = document.querySelector("#selectedSeats");
            // mengubah array jd string, dipisahkan dengan tanda tertentu
            selectedSeatsEl.innerText = seats.join(", ");

            const btnOrder = document.getElementById('btnOrder');
            // kalu seats nya lebih sama dengan satu ganti warna
            if (seats.length >= 1) {
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.style.cursor = 'pointer';
                btnOrder.onclick = createTiket;

            } else {
                btnOrder.style.background = '';
                btnOrder.style.color = '';
                btnOrder.style.cursor = 'not-allowed';
                btnOrder.onclick = null;

            }
        }

        // ajax = asinkronus javascript and xml:
        // proses mengambil atau menambahkan data dari/ke db, hanya bisa digunakan dalam jquery
        // jquery (library yang penulisannya js modern dan gaya penulisan yang lebih singkat)
        function createTiket() {
            $.ajax({
                url: "{{ route('ticket.store') }}",
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    hours: $("#hours").val(),
                    quantity: seats.length,
                    total_price: totalPrice,
                    row_of_seats: seats,
                },
                success: function(response) {
                    let ticketId = response.data.id;
                    window.location.href = `/tickets/${ticketId}/order`;

                },
                error: function(massage) {
                    alert("terjadi error")
                }
            })



        }
    </script>
@endpush
