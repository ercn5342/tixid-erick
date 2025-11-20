@extends('templates.app')

@section('content')
    <div class="container my-5 p-4 card">
        <div class="card body">
            <h5 class="mb-5">RINGKASAN PEMESANAN</h5>
            <div class="d-flex">
                <img src="{{ asset('storage/' . $ticket['schedule']['movie']['poster']) }}" alt="" widht="120px">
                <div>
                    <b class="text-warning">{{ $ticket['schedule']['cinema']['name'] }}</b>
                    <b class="text-warning">{{ $ticket['schedule']['movie']['title'] }}</b>

                    <table>
                        <tr>
                            <td>Genre:</td>
                            <td style="width: 50px"></td>
                            <td>{{ $ticket['schedule']['movie']['title'] }}</td>
                        </tr>
                        <tr>
                            <td>Sutradara:</td>
                            <td style="width: 50px"></td>
                            <td>{{ $ticket['schedule']['movie']['director'] }}</td>
                        </tr>
                        <tr>
                            <td>Durasi:</td>
                            <td style="width: 50px"></td>
                            <td>{{ $ticket['schedule']['movie']['duration'] }}</td>
                        </tr>
                        <tr>
                            <td>Rating:</td>
                            <td style="width: 50px"></td>
                            <td>{{ $ticket['schedule']['movie']['age_rating'] }}</td>
                        </tr>
                    </table>
                </div>
            </div>


            <b class="text-secondary">nomor pesanan: {{ $ticket['id'] }}</b>
            <hr>
            <b>detail pesanan</b>
            <table>

                <tr>
                    <td>Kursi Dipilih</td>uuuf
                    <td style="width: 50px"></td>
                    <td><b>{{ implode(',', $ticket['row_of_seats'])}}</b></td>
                </tr>
                <tr>
                    <td>Harga Tiket</td>
                    <td style="width: 50px"></td>
                    <td>Rp.<b>{{ number_format($ticket['schedule']['price'], 0, ',', '.') }}</b></td>
                </tr>
                <tr>
                    <td>Biaya Layanan</td>
                    <td style="width: 50px"></td>
                    <td>Rp. 4000 <b>{{ $ticket['quantity']}}</b></td>
                </tr>
            </table>
            <b>Gunakan Promo: </b>
            <select name="promo_id" id="promo_id" class="form-select"
            onchange="selectPromo(this)">
                @if (count($promos) < 1)
                    <option disabled hidden selected>
                        Tidak ada Promo Aktif saat ini
                    </option>
                @else
                    <option disabled hidden selected> Pilih Promo </option>
                    @foreach ($promos as $promo)
                    <option value="{{ $promo['id']}}">
                        {{ $promo['promo_code'] }} - {{ $promo['type'] == 'percent' ? $promo['discount']. '%' : 'Rp.'.  number_format($promo['discount'], 0, ',', '.')  }}
                    </option>
                @endforeach
                @endif

            </select>
        </div>

    </div>

    <input type="hidden" name="ticket_id" value="{{ $ticket['id'] }}" id="ticket_id">
    <div class="fixed-bottom w-100 p-4 text-center" style="background:#0f6fff; color:white; cursor:pointer;" onclick="createQr()">
        <b>Bayar Sekarang</b>
    </div>
@endsection

@push('script')
    <script>
        let promoId = null;
        function selectPromo(element){
            // isi nilai promo dari value select
            promoId = element.value;
        '=[/]'
        }

        function createQr(){
            let data = {
                _token: '{{ csrf_token() }}',
                promo_id: promoId,
                ticket_id: $("#ticket_id").val(),
            }
            $.ajax({
                url:"{{ route('ticket.payment')}}",
                type: "POST",
                data: data,
                success: function(response){
                    const ticketId = response.data.ticket_id;
                    window.location.href = `/tickets/${ticketId}/payment`;
                },
                error: function(xhr){
                    alert("terjadi Kesalahan");
                    console.error(xhr.responseText);
                }
            })


        }
    </script>
@endpush
