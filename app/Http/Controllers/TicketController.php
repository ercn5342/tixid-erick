<?php

namespace App\Http\Controllers;


use App\Models\Ticket;
use App\Models\Schedule;
use App\Models\Promo;
use App\Models\TicketPayment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ticketActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();
        // <> = tidak sama dengan
        $ticketNonActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', '>',now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();

        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));
    }

    public function showSeats($scheduleId, $hourId)
    {
        $schedule = Schedule::where('id', $scheduleId)->with('cinema')->first();
        $hour = $schedule['hours'][$hourId] ?? '-';
        // wheredate: mencari berdasarkan tanggal
        // where has untuk relasi
        $seats = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('paid_date', now()->format('Y-m-d'));
        })->whereTime('hours', $hour)->pluck('row_of_seats');
        // pluck() = hanya mengambil dari satu field, bedanya dengan jika value ambil 1 data pertama dari field tsb, kalau pluck( ) ambil semuat data dari field tsb
        $seatsFormat = array_merge(...$seats);
        //(...): spread operator: mengeluarkan nilai array
        // spread operator mengeluarkan nilai arrayn lalu disimpan lagi ke 1 dimensi oleh array merge()
        // dd($seats);
        return view('schedule.show-seats', compact('schedule', 'hour', 'seats', 'seatsFormat'));
    }

    public function ticketOrder($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with('schedule.movie', 'schedule.cinema')->first();

        $promos = Promo::where('actived', 1)->get();
        return view('schedule.order', compact('ticket', 'promos'));
    }

    public function ticketPayment(Request $request)
    {
        $barcode = 'TICKET' . $request->ticket_id;

        $qrImage = QrCode::format('svg')->size(300)->margin(2)->errorCorrection('H')->generate($barcode);

        $filename = $barcode . '.svg';
        $path = 'barcodes/' . $filename;
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $request->ticket_id,
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now(),
        ]);

        $ticket = Ticket::find($request->ticket_id);
        $totalPrice = $ticket['total_price'];
        if ($request->promo_id != NULL) {
            $promo = Promo::find($request->promo_id);
            if ($promo['type'] == 'percent') {
                $discount = $ticket['total_price'] * ($promo['discount'] / 100);
            } else {
                $discount = $promo['discount'];
            }
            $totalPrice = $ticket['total_price'] - $discount;
        }
        // update total harga setelah mengunakan diskon
        $updateTicket = Ticket::where('id', $request->ticket_id)->update([
            'promo_id' => $request->promo_id,
            'total_price' => $totalPrice,
        ]);

        return response()->json([
            'message' => 'Berhasil membuat pesanan tiket sementara!',
            'data' => $createData,
        ]);
    }

    public function ticketPaymentPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['promo', 'ticketPayment', 'schedule'])->first();
        return view('schedule.payment', compact('ticket'));
    }

    public function paymentProof($ticketId)
    {
        $updateData = Ticket::where('id', $ticketId)->update([
            'actived' => 1,
        ]);

        $updatePayment = TicketPayment::where('ticket_id', $ticketId)->update([
            'paid_date' => now(),
        ]);

        return redirect()->route('ticket.receipt', $ticketId);
    }

    public function ticketReceipt($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first();
        // dd($ticket['ticketPayment']);
        return view('schedule.receipt', compact('ticket'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'schedule_id' => 'required',
            'hours' => 'required',
            'total_price' => 'required',
            'quantity' => 'required',
            'row_of_seats' => 'required',
        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'hours' => $request->hours,
            'total_price' => $request->total_price,
            'quantity' => $request->quantity,
            'row_of_seats' => $request->row_of_seats,
            'actived' => 0,
            'date' => now(),
        ]);

        return response()->json([
            'message' => 'berhasil membuat data',
            'data' => $createData,
        ]);
    }

    public function chartData()
    {
        $month = now()->format('m');
        $tickets = Ticket::whereHas('ticketPayment', function($n) use($month){
            $n->whereMonth('paid_date', $month);
        })->get()->groupBy(function($ticket) {
            return \Carbon\Carbon::parse($ticket->ticketPayment->paid_date)->format('Y-m-d');
        })->toArray();

        $labels = array_keys($tickets);

        $data = [];

        foreach($tickets as $item){
            array_push($data, count($item));
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);

    }

    public function exportPDF($ticketId)
    {
        // data yang dikirim harus berupa array
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'promo', 'ticketPayment'])->first()->toArray();
        // buat inisial data yang digunakan pada blade pdf
        view()->share('ticket', $ticket);
        // generate file blade yang akan dicetak pdf
        $pdf = Pdf::loadview('schedule.export-pdf', $ticket);
        $filename = 'TICKET' . $ticket['id']. '.pdf';
        return $pdf->download($filename);

    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
