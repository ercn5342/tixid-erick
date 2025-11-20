<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Cinema;
use App\Models\Movie;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cinemas = Cinema::all();
        $movies = Movie::where('actived', 1)->get();
        $schedules = Schedule::with(['movie', 'cinema'])->get();
        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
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
        //
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // karena hours itu array jadi validasinya .*.
            'hours' => 'required',
        ], [
            'cinema_id.required' => 'nama bioskop wajib diisi',
            'movie_id.required' => 'nama film wajib diisi',
            'price.required' => 'harga wajib diisi',
            'price.numeric' => 'harga harus dalam bentuk angka',
            'hours.*.required' => 'Waktu wajib diisi',
        ]);

        // ambil data jika sudah ada berdasarkan bioskop dan film yang sama
        $schedule = Schedule::where('cinema_id', $request->cinema_id)
            ->where('movie_id', $request->movie_id)
            ->first();


        // jika ada data bioskop dan film yang sama
        if ($schedule) {
            // ambil data jam sebelumnya
            $hours = $schedule['hours'];
        }else{
            // kalo blum ada data hours dibuat kosong dulu
            $hours = [];
        }


        // gabungkan hours sebelumnya dengan hours baru dari input ($request->hours)
         $mergedHours = array_merge($hours, $request->hours);
        // jika ada jam ynag sama hilangkan dupe data
        // gunakan data jam ini utk db
        $newHours = array_unique($mergedHours);


        // updateOrCreate : mengubah data kalau udah ada, ubah data kalo blm ada

        $createData = Schedule::updateOrCreate([
            // acuan update berdasarkan data film dan bioskop yang ada
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ],[
            'price' => $request->price,
            // karena hours itu array jadi validasinya .*.
            'hours' => $newHours,
        ]);

        if ($createData) {
            return redirect()->route('staff.schedule.index')->with('success', 'Berhasil Membuat data Film');
        } else {
            return redirect()->route('staff.schedule.create')->with('error', ' Gagal! Silahkan Coba Lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $schedule =  Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i',
        ], [
            'price.required' => 'Harga wajib diisi',
            'price.numeric' => 'Harga harus berupa angka',
            'hours.*.required' => 'Jam Tayang wajib diisi',
            'hours.*.date_format' => 'Format Jam Tayang tidak valid',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours,
        ]);

        if ($updateData) {
            return redirect()->route('staff.schedule.index')->with('success', 'Jadwal berhasil diupdate');
        } else {
            return redirect()->back()->with('error', 'Jadwal gagal diupdate, noob banget');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedule.index')->with('success', 'Jadwal berhasil dihapus');
    }


    public function trash()
    {
        //
        $scheduleTrash = Schedule::with(['cinema','movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {

        //
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();
        return redirect()->route('staff.schedule.index')->with('success', 'Berhasil Mengembalikan data!');

    }

    public function permaDelete($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->forceDelete();
        return redirect()->route('staff.schedule.index')->with('success', 'Berhasil Menghapus data seutuhnya!');

    }

    public function datatables()
    {
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return DataTables::of($schedules)
            ->addIndexColumn()
            ->addColumn('movie_name', function($schedule) {
                return $schedule->movie->title;
            })
            ->addColumn('hours', function($schedule) {

                // menyiapkan elemen ul di variabel
                $list = '<ul>';

                foreach($schedule->hours as $hour) {
                    // concatenate (menggabungkan) elemen hour ke $list
                    $list .= "<li>$hour</li>";
                }

                // menutup element ul
                $list .= '</ul>';
                return $list;
            })
            ->addColumn('action', function($schedule){
                $btnEdit =
                '<a href="'. route('staff.schedule.edit', $schedule->id). '" class="btn btn-primary" >
                Edit</a>';
                $btnDelete =
                '
                <form action="'. route('staff.schedule.delete', $schedule->id). ' " method="POST" style="display:inline-block;">
                    '. csrf_field() . method_field('DELETE') .'
                    <button type="button" class="btn btn-danger">hapus</button>
                </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">'
                            .  $btnEdit . $btnDelete .
                        '</div>';
            })
            ->rawColumns(['hours', 'action'])
            ->make(true);
    }
}
