@extends('templates.app')

@section('content')
    <div class="card w-50 d-block mx-auto my-5 p-5">
        <div class="card-body">
            <img src="{{ asset('storage/' . $ticket['ticketPayment']['barcode']) }}" alt="barcode" class="d-block mx-auto">
            <div class="d-flex justify-content-between">
                <p>{{ $ticket['quantity'] }} Tiket</p>
            </div>
            <div class="d-flex justify-content-between">
                <p>Harga Tiket</p>
                <p><b>
                        Rp. {{ number_format($ticket['schedule']['price'], 0, ',', '.') }}
                        <span class="text-secondary">x {{ $ticket['quantity'] }}</span>
                    </b></p>

            </div>
            <div class="d-flex justify-content-between">
                <p>Biaya Layanan</p>
                <b>
                    <p>Rp. 4.000<span>x {{ $ticket['quantity'] }}</span></p>
                </b>
            </div>

            <div class="d-flex justify-content-between">
                <p>Promo</p>
                @if ($ticket['promo_id'] != null)
                    <p><b>{{ $ticket['promo']['type'] == 'percent'
                        ? $ticket['promo']['discount'] . '%'
                        : 'Rp.' . number_format($ticket['promo']['discount'], 0, ',', '.') }}</b>
                    </p>
                @else
                    <p><b>-</b></p>
                @endif
            </div>
            <hr>
            @php
                $price = $ticket['total_price'] + 4000 * $ticket['quantity'];
            @endphp
            <div class="d-flex justify-content-center">
                <p><b>Rp. {{ number_format($price, 0, ',', '.') }} </b></p>
            </div>
            <form action="{{ route('ticket.payment.proof', $ticket['id'])}}" method="POST">
                @csrf
                @method('patch')
                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    Bayar Sekarang
                </button>

            </form>
        </div>
    </div>
@endsection
