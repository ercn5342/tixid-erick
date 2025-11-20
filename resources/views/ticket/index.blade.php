@extends('templates.app')

@push('style')
    <style>
        .ticket-wrapper {
            width: 50%;
            margin-left: 20px;
        }

        .ticket-item {
            width: 340px;
            padding: 10px 22px;
        }

        .studio-title {
            margin: 0;
        }

        .separator {
            margin: 10px 0;
            height: 1px;
            border: none;
            background: rgba(0, 0, 0, 0.2);
        }

        .ticket-title {
            margin: 0 0 8px 0;
            font-weight: bold;
        }

        .ticket-detail {
            font-weight: bold;
            display: inline-block;
            width: 60px;
        }
    </style>
@endpush
@section('content')
    <div class="container card my-5 p-4">
        <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button"
                        role="tab" aria-controls="profile" aria-selected="false">Tiket Aktif</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button"
                        role="tab" aria-controls="contact" aria-selected="false">Tiket Non-Aktif</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <h5 class="my-4">Data Tiket Aktif, {{ Auth::user()->name }}</h5>
                    <div class="d-flex flex-wrap">
                        @foreach ($ticketActive as $ticket)
                            <div class="w-25 me-4 p-4" style="border:1px solid #eaeaea;border-radius:5px;">
                                <div class="d-flex justify-content-between">
                                    <div><b>{{ $ticket['schedule']['cinema']['name'] }}</b></div>
                                    <div>
                                        <h5>STUDIO</h5>
                                    </div>
                                </div>
                                <hr>
                                <div class="ticket-body text-start">
                                    <p class="ticket-title">{{ $ticket['schedule']['movie']['title'] }}</p>
                                    <div class="ticket-details">
                                        <p>Tanggal:
                                            {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, y') }}
                                        </p>
                                        {{-- F = nama bulan --}}
                                        <p>Waktu: {{ \Carbon\Carbon::parse($ticket['hours'])->format('H:1') }}</p>
                                        <p>Kursi: {{ implode($ticket['row_of_seats']) }}</p>
                                        @php
                                            $price = $ticket['total_price'] + 4000 * $ticket['quantity'];
                                        @endphp
                                        <p>Harga Tiket: {{ number_format($ticket['schedule']['price'], 0, ',', '.') }} </p>
                                    </div>
                                    <a href="{{ route('ticket.export_pdf', $ticket['id']) }}"
                                        class="btn btn-secondary mt-3">
                                        Unduh sebagai pdf
                                    </a>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                    <h5 class="my-4">Data Tiket Tidak Aktif, {{ Auth::user()->name }}</h5>
                    <div class="d-flex flex-wrap">
                        @foreach ($ticketNonActive as $ticket)
                            <div class="w-25 me-4 p-4" style="border:1px solid #eaeaea;border-radius:5px;">
                                <div class="d-flex justify-content-between">
                                    <div><b>{{ $ticket['schedule']['cinema']['name'] }}</b></div>
                                    <div>
                                        <h5>STUDIO</h5>
                                    </div>
                                </div>
                                <hr>
                                <div class="ticket-body text-start">
                                    <p class="ticket-title">{{ $ticket['schedule']['movie']['title'] }}</p>
                                    <div class="ticket-details">
                                        <p>Tanggal: <b class="text-danger">
                                                {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, y') }}
                                            </b>
                                        </p>
                                        {{-- F = nama bulan --}}
                                        <p>Waktu: {{ \Carbon\Carbon::parse($ticket['hours'])->format('H:1') }}</p>
                                        <p>Kursi: {{ implode($ticket['row_of_seats']) }}</p>
                                        @php
                                            $price = $ticket['total_price'] + 4000 * $ticket['quantity'];
                                        @endphp
                                        <p>Harga Tiket: {{ number_format($ticket['schedule']['price'], 0, ',', '.') }} </p>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
