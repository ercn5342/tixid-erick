<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;


class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cinemas = Cinema::all();
        return view('admin.cinema.index', compact('cinemas'));
    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    //
    public function cinemaSchedule($cinema_id) {
        // wherehas mengambil data yang memiliki relasi
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q){
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinemas-schedule', compact('schedules'));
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
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'nama Bioskop wajib diisi',
            'name.min' => 'nama bioskop wajib diisi dengan minimal 3 huruf',
            'location.required' => 'lokasi wajib diisi',
            'location.min' => 'lokasi wajib diisi minimal 3 huruf',
        ]);

        $createCinema = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        if ($createCinema) {
            return redirect()->route('admin.cinema.index')->with('success', 'berhasil membuat data bioskop');
        }else {
            return redirect()->back()->with('error', 'gagal, silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $cinemas = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinemas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'nama Bioskop wajib diisi',
            'name.min' => 'nama bioskop wajib diisi dengan minimal 3 huruf',
            'location.required' => 'lokasi wajib diisi',
            'location.min' => 'lokasi wajib diisi minimal 10 huruf',
        ]);

        $updateCinema = Cinema::where('id', $id)->update( [
            'name' => $request->name,
            'location' => $request->location,
        ]);

        if ($updateCinema) {
            return redirect()->route('admin.cinema.index')->with('success', 'berhasil mengubah data bioskop');
        }else {
            return redirect()->back()->with('error', 'gagal mengubah, silahkan coba lagi');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $deleteData = Cinema::where('id', $id)->delete();

        if($deleteData) {
           return redirect()->route('admin.cinema.index')->with('success', 'berhasil menghapus data bioskop');
        }else {
            return redirect()->back()->with('error', 'gagal menghapus, silahkan coba lagi');
        }
    }

    public function export() {
        // file yg diunduh
        $filename = 'data-bioskop.xlsx';
        // proses unduh
        return Excel::download(new CinemaExport, $filename);
    }

    // Method Recycle
    public function trash()
    {
        //
        $cinemaTrash = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));

    }

    public function restore($id)
    {

        //

        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema->restore();
        return redirect()->route('admin.cinema.trash')->with('success', 'Berhasil Mengembalikan data!');

    }

    public function permaDelete($id)
    {

        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema->forceDelete();
        return redirect()->route('admin.cinema.trash')->with('success', 'Berhasil Menghapus data seutuhnya!');

    }

    public function datatables()
{
    $cinemas = Cinema::query();

    return DataTables::of($cinemas)
        ->addIndexColumn()
        ->addColumn('action', function($cinema){
            $btnEdit = '<a href="'. route('admin.cinema.edit', $cinema->id). '" class="btn btn-primary">Edit</a>';
            $btnDelete = '
                <form action="'. route('admin.cinema.delete', $cinema->id). '" method="POST" style="display:inline-block;">
                    '. csrf_field() . method_field('DELETE') .'
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';
            return '<div class="d-flex justify-content-center gap-2">'. $btnEdit . $btnDelete .'</div>';
        })
        ->rawColumns(['action'])
        ->make(true);
}
}

