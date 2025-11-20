<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Softdeletes;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Promo;

class TicketPayment extends Model
{
    //
    use Softdeletes;
    protected $fillable = [
        'ticket_id',
        'barcode',
        'status',
        'booked_date',
        'paid_date'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }


}
