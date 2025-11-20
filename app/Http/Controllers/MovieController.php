<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    public function home()
    {
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'desc')->take(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovies(Request $request)
    {
        $title = $request->search_movie;
        if ($title != "") {
            $movies = Movie::where('title', 'LIKE', '%' . $title . '%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }

        return view('home_movies', compact('movies'));
    }

    public function chartData()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data,
        ]);
    }

    public function movieSchedules(Request $request, $movie_id)
    {
        // // ambil data film beserta schedule dan bioskop pada schedule
        // // schedules.cinema -> karena relasi cinema ada di schedule bukan di movie
        // // first() -> ambil satu data movie
        // $movie = Movie::where('id', $movie_id)->with(['schedules','schedules.cinema'])->first();

        // return view('schedule.detail', compact('movie'));

        // $ascend = Movie::with(['schedules.cinema'])->findOrFail($movie_id);

        // $movie->schedules = $movie->schedules->sortBy(function ($schedule) {
        //     return $schedule->cinema->name;
        // })->values();

        // return view('movies.detail', compact('ascend'));

        // // $q mewakilan model schedule
        // // use $priceSort menggunakan variabel dalam function

        $priceSort = $request->price;
        $alphabetSort = $request->alphabet;

        if ($priceSort) {
            $movie = Movie::where('id', $movie_id)->with(['schedules' =>
            function ($q) use ($priceSort) {
                $q->orderBy('price', $priceSort);
            }, 'schedules.cinema'])->first();
        } else {
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        };

        if ($alphabetSort && $alphabetSort == 'ASC') {
            $movie->schedules = $movie->schedules
                                ->sortBy(fn($s) => $s->cinema->name)
                                ->values();
        } else {
            $movie->schedules = $movie->schedules
                                ->sortByDesc(fn($s) => $s->cinema->name)
                                ->values();
        };

        return view('schedule.detail', compact('movie'));

        // where ('field' , 'value') -> mencari data
        // get() -> mengambil semua data dari hasil pencarian/filter
        // mengurutkan -> orderBy('field', 'ASC/DESC') : ASC = ascending (terlama-terbaru), DESC = descending (terbaru-terlama)
        // limit(Angka) -> mengambil sejumlah data yg ditentukan

        // $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();

        // return view('home', compact('movies'));
    }

    public function find(request $request)
    {

        $title = $request->search_movie;
        if ($title != "") {
            $movies = Movie::where('title', 'LIKE', '%' . $title . '%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }


        return view('home_movies', compact('movies'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate(
            [
                'title' => 'required|min:3',
                'genre' => 'required|min:3',
                'duration' => 'required',
                'director' => 'required|min:3',
                'age_rating' => 'required|integer',
                'description' => 'required|min:10',
                'poster' => 'required|image|mimes:jpeg,png,jpg,webp,svg',
                'description' => 'required|min:10',
            ],
            [
                'title.required' => 'Judul film wajib diisi',
                'genre.required' => 'Genre film wajib diisi',
                'duration.required' => 'Durasi film wajib diisi',
                'director.required' => 'Sutradara film wajib diisi',
                'age_rating.required' => 'Usia Minimal Penonton wajib diisi',
                'age_rating.numeric' => 'Usia Minimal Penonton harus diisi angka',
                'description.required' => 'Deskripsi film wajib diisi',
                'description.min' => 'Sinopsis film minimal 10 karakter',
                'poster.required' => 'Poster film wajib diisi',
                'poster.mimes' => 'Poster film harus berupa file dengan ekstensi: jpeg, png, jpg, gif, svg',
            ],
        );

        // ambil file
        $gambar = $request->file('poster');
        //baut nama baru di filenyua , agar tidak ada nama file yang sama
        $namaGambar = Str::random(5) . '-poster.' . $gambar->getClientOriginalExtension();
        // simpan file di public
        $path = $gambar->storeAs('poster', $namaGambar, 'public');

        $createData = Movie::create([
            'title' => $request->title,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path, //path berisi lokasi file yang disinmpan dari storeAS
            'description' => $request->description,
            'actived' => 1,
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil Membuat data Film');
        } else {
            return redirect()->route('admin.movies.create')->with('error', ' Gagal! Silahkan Coba Lagi');
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate(
            [
                'title' => 'required|min:3',
                'genre' => 'required|min:3',
                'duration' => 'required',
                'director' => 'required|min:3',
                'age_rating' => 'required|integer',
                'description' => 'required|min:10',
                'poster' => 'mimes:jpeg,png,jpg,webp,svg',
                'description' => 'required|min:10',
            ],
            [
                'title.required' => 'Judul film wajib diisi',
                'genre.required' => 'Genre film wajib diisi',
                'duration.required' => 'Durasi film wajib diisi',
                'director.required' => 'Sutradara film wajib diisi',
                'age_rating.required' => 'Usia Minimal Penonton wajib diisi',
                'age_rating.numeric' => 'Usia Minimal Penonton harus diisi angka',
                'description.required' => 'Deskripsi film wajib diisi',
                'description.min' => 'Sinopsis film minimal 10 karakter',
                'poster.mimes' => 'Poster film harus berupa file dengan ekstensi: jpeg, png, jpg, gif, svg',
            ],
        );
        $movie = Movie::find($id);
        if ($request->file('poster')) {
            $fileSebelumnya = storage_path('app/public/' . $movie['poster']);
            if (file_exists($fileSebelumnya)) {
                unlink($fileSebelumnya);
            }

            $gambar = $request->file('poster');
            //baut nama baru di filenyua , agar tidak ada nama file yang sama
            $namaGambar = Str::random(5) . '-poster.' . $gambar->getClientOriginalExtension();
            $path = $gambar->storeAs('poster', $namaGambar, 'public');
        }

        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path ?? $movie['poster'], //path berisi lokasi file yang disinmpan dari storeAS
            'description' => $request->description,
            'actived' => 1,
        ]);
        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengubah data Film');
        } else {
            return redirect()->route('admin.movies.create')->with('error', ' Gagal! Silahkan Coba Lagi');
        }
    }

    public function toggle($id)
    {
        $movie = Movie::find($id);

        $movie->actived = !$movie->actived;
        $movie->save();

        if ($movie) {
            return redirect()->route('admin.movies.index')->with('success', 'Status film berhasil diperbarui!');
        } else {
            return redirect()->route('admin.movies.index')->with('error', 'Gagal diperbarui');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $deleteData = Movie::where('id', $id)->delete();

        if ($deleteData) {
            return redirect()->route('admin.movies.index')->with('success', 'berhasil menghapus data bioskop');
        } else {
            return redirect()->back()->with('error', 'gagal menghapus, silahkan coba lagi');
        }
    }

    public function exportExcel()
    {
        $filename = 'data-film.xlsx';
        return Excel::download(new MovieExport, $filename);
    }

    public function trash()
    {
        //
        $movieTrash = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movieTrash'));
    }

    public function restore($id)
    {

        //
        $movie = Movie::onlyTrashed()->find($id);
        $movie->restore();
        return redirect()->route('admin.movie.index')->with('success', 'Berhasil Mengembalikan data!');
    }

    public function permaDelete($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        $movie->forceDelete();
        return redirect()->route('staff.movie.index')->with('success', 'Berhasil Menghapus data seutuhnya!');
    }

    public function datatables()
    {
        $movies = Movie::query();

        return DataTables::of($movies)
            ->addIndexColumn()
            ->addColumn('poster_img', function ($movie) {
                $url = asset('storage/'. $movie->poster);
                return '<img src=" '. $url . ' "width="70px">';
            })
            ->addColumn('actived_badge', function($movie) {
                if($movie->actived) {
                    return '<span class="badge badge-success">Aktif</span>';
                }else{
                    return '<span class="badge badge-danger">nonaktif</span>';

                }
            })
            ->addColumn('action', function($movie){
                $btnDetail =
                '<button type="button" class="btn btn-secondary" onclick=\'showModal('. json_encode($movie) . ')\'>
                detail</button>';
                $btnEdit =
                '<a href="'. route('admin.movies.edit', $movie->id). '" class="btn btn-primary" >
                Edit</a>';
                $btnDelete =
                '
                <form action="'. route('admin.movies.delete', $movie->id). ' " method="POST" style="display:inline-block;">
                    '. csrf_field() . method_field('DELETE') .'
                    <button class="btn btn-danger">hapus</button>
                </form>';
                $btnNonAktif = '';
                if($movie->actived){
                    $btnNonAktif = '
                    <form action="'. route('admin.movies.toggle', $movie->id). '" method="POST" style="display:inline-block;">
                        '. csrf_field() . method_field('PUT') .'
                        <button class="btn btn-warning">Non Aktif</button>
                    </form>
                    ';
                }
                return '<div class="d-flex justify-content-center align-items-center gap-2">'
                            . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif .
                        '</div>';
            })
            ->rawColumns(['poster_img', 'actived_badge', 'action'])
            ->make(true);
    }
}
