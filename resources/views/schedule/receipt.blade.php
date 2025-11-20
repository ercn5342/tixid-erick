@extends('templates.app')

@section('content')
    <div class="card w-50 d-block my-5 p-4">
        <div class="d-flex justify-content-end mb-3">
            <a class="btn btn-secondary" href="{{ route('ticket.export_pdf', $ticket['id'])}}">
                unduh pdf
            </a>
        </div>
        <div class="card-body d-flex justify-content-center flex-wrap">
            @foreach ($ticket['row_of_seats'] as $kursi)
                <div class="me-3">
                    <b>Nama Bioskop: {{ $ticket['schedule']['cinema']['name'] }}</b>
                    <hr>
                    <b>Nama Film: {{ $ticket['schedule']['movie']['title'] }}</b>
                    <p> Tanggal: {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, y') }}</p>
                    {{-- F = nama bulan --}}
                    <p>Waktu: {{ \Carbon\Carbon::parse($ticket['hours'])->format('H:1') }}</p>
                    <p>Kursi: {{ $kursi }}</p>
                    <p>Harga Tiket: {{ number_format($ticket['schedule']['price'], 0, ',', '.') }} </p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
