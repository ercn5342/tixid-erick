@extends('templates.app')

@push('style')
    <style>
        .ticket-wrapper {
            width: 50%;
            margin-left:20px;
        }

        .ticket-item{
            width:340px;
            padding: 10px 22px;
        }
        .studio-title{
            margin:0;
        }

        .separator{
            margin: 10px 0;
            height:1px;
            border:none;
            background:rgba(0, 0, 0, 0.2);
        }

        .ticket-title{
            margin: 0 0 8px 0 ;
            font-weight:bold;
        }

        .ticket-detail{
            font-weight:bold;
            display:inline-block;
            width:60px;
        }
    </style>
@endpush

@section('content')
    <div class="tickets-wrapper">
        @foreach ($ticket['row_of_seats'] as $item)
            <div class="ticket-item">
                <div class="ticket-header">
                    <div>
                        <b>{{ $ticket['schedule']['cinema']['name'] }}</b>
                    </div>
                    <h5 class="studio-title">
                        STUDIO
                    </h5>
                </div>

                <hr class="separator">
                <div class="ticket-body">
                    <p class="ticket-title">{{ $ticket['schedule']['movie']['title'] }}</p>

                    <div class="ticket-detail">
                        <p>Tanggal: {{ \Carbon\Carbon::parse($ticket['ticket_payment']['booked_date'])->format('d F, y') }}
                        </p>
                        {{-- F = nama bulan --}}
                        <p>Waktu: {{ \Carbon\Carbon::parse($ticket['hours'])->format('H:1') }}</p>
                        <p>Kursi: {{$item}}</p>
                        <p>Harga Tiket: {{ number_format($ticket['schedule']['price'], 0, ',', '.') }} </p>
                    </div>
                </div>
        @endforeach

    </div>
@endsection
