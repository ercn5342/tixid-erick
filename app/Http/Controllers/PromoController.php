<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::orderBy('created_at', 'desc')->get();
        return view('staff.promo.index', compact('promos'));
    }

    public function create()
    {
        return view('staff.promo.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'promo_code' => 'required|string|max:255|unique:promos,promo_code',
            'type'       => 'required|in:percent,rupiah',
            'discount'   => 'required|numeric|min:0',
        ], [
            'promo_code.required' => 'Promo Harus diisi',
            'type.required' => 'Promo Harus diisi',
            'dicount.required'=>'Diskon Harus diisi',
        ]);

        // Map input dari form ke kolom di database
        $createPromo = Promo::create([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount,
            'actived' => 1,
        ]);

        if ($createPromo) {
            return redirect()->route('staff.promo.index')->with('success', 'Berhasil Membuat data Film');
        } else {
            return redirect()->route('staff.promo.create')->with('error', ' Gagal! Silahkan Coba Lagi');
        }
    }

    public function edit($id)
    {
        $promo = Promo::find($id);
        return view('staff.promo.edit', compact('promo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'promo_code' => 'required|string|max:255|unique:promos,promo_code',
            'type'       => 'required|in:percent,rupiah',
            'discount'   => 'required|numeric|min:0',
        ], [
            'promo_code.required' => 'Promo Harus diisi',
            'type.required' => 'Promo Harus diisi',
            'dicount.required'=>'Diskon Harus diisi',
        ]);

        $updateData = Promo::where('id',$id)->update([
        'promo_code' => $request->promo_code,
        'type'       => $request->type,
        'discount'   => $request->discount,
        'actived'    => $request->has('actived') ? 1 : 0, // ceklis atau tidak
    ]);

    if($updateData){
        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil diperbarui.');
    }else{
        return redirect()->back()-with('failed','Gagal! silahkan coba lagi');
    }
}



    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dihapus.');
    }

    public function toggle($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->active = $promo->active == 1 ? 0 : 1;
        $promo->save();

        return redirect()->route('staff.promo.index')->with('success', 'Status film berhasil diubah!');
    }

    public function exportPromo() {
        // file yg diunduh
        $filename = 'data-promo.xlsx';
        // proses unduh
        return Excel::download(new PromoExport, $filename);
    }

    public function trash()
    {
        //
        $promoTrash = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promoTrash'));
    }

    public function restore($id)
    {

        //
        $promo = Promo::onlyTrashed()->find($id);
        $promo->restore();
        return redirect()->route('staff.promo.index')->with('success', 'Berhasil Mengembalikan data!');

    }

    public function permaDelete($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->forceDelete();
        return redirect()->route('staff.promo.index')->with('success', 'Berhasil Menghapus data seutuhnya!');

    }

    public function datatables()
    {
        $promos = Promo::query();

        return DataTables::of($promos)
            ->addIndexColumn()
            ->addColumn('status', function($promo) {
                if($promo->actived == 1){
                    $status = '
                    <span class="badge bg-info">aktif</span>
                    ';
                    return $status;
                }else{
                    $status = '
                    <span class="badge bg-secondary">tidak aktif</span>
                    ';
                    return $status;
                }
            })
            ->addColumn('action', function($promo){
                $btnEdit =
                '<a href="'. route('staff.promo.edit', $promo->id). '" class="btn btn-primary" >
                Edit</a>';
                $btnDelete =
                '
                <form action="'. route('staff.promo.delete', $promo->id). ' " method="POST" style="display:inline-block;">
                    '. csrf_field() . method_field('DELETE') .'
                    <button type="button" class="btn btn-danger">hapus</button>
                </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">'
                            .  $btnEdit . $btnDelete .
                        '</div>';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

}
