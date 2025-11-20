<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $users = User::all();
        return view('admin.user.index', compact('users'));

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
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required|min:8'
        ], [
            'name.required' => 'nama wajib diisi',
            'name.min' => 'nama wajib diisi dengan minimal 3 huruf',
            'email.required' => 'email wajib diisi',
            'email.dns' => 'email harus memiliki dns yang valid',
            'password.required' => 'password wajib diisi',
            'password.min' => 'password wajib diisi, minimal 8 huruf'
        ]);

        $createUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);

        if ($createUser) {
            return redirect()->route('admin.user.index')->with('success', 'berhasil membuat data bioskop');
        }else {
            return redirect()->back()->with('error', 'gagal, silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $users = User::find($id);

        return view('admin.user.edit', compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'name' => 'required|min:3',
            'role' => 'required',
        ], [
            'name.required' => 'Nama wajib diisi',
            'name.min' => 'nama wajib diisi dengan minimal 3 huruf',
        ]);

        $updateUser = User::where('id', $id)->update( [
            'name' => $request->name,
            'role' => $request->role,
        ]);

        if ($updateUser) {
            return redirect()->route('admin.user.index')->with('success', 'berhasil mengubah data pengguna');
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
        $deleteData = User::where('id', $id)->delete();

        if($deleteData) {
           return redirect()->route('admin.user.index')->with('success', 'berhasil menghapus data bioskop');
        }else {
            return redirect()->back()->with('error', 'gagal menghapus, silahkan coba lagi');
        }
    }

    public function signUp(Request $request)
    {
        // Request $request : class mengambil value dari formulir
        // validasi

        $request->validate([
            // 'name_input' -> 'tipe_validasi'
            // required : wajib di isi, min: minimal karakter (teks)

            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            // email: dns => email valid, @gmail, @company.co dsb
            'email' => 'required|email:dns',
            'password' => 'required|min:8'
        ], [
            'first_name.required' => 'nama depan wajib diisi',
            'first_name.min' => 'nama depan wajib diisi dengan minimal 3 huruf',
            'last_name.required' => 'nama belakang wajib diisi',
            'last_name.min' => 'nama belakang wajib diisi dengan minimal 3 huruf',
            'email.required' => 'email wajib diisi',
            'email.email' => 'email wajb diisi dengan data yang valid',
            'password.required' => 'password wajib diisi',
            'password.min' => 'password wajib diisi, minimal 8 huruf'
        ]

        );

        $createuser = User::create([
            // 'nama_kolum' > request->name_input
            'name' => $request->first_name . " ". $request->last_name,
            'email' => $request->email,
            // Hash : enkripsi data (mengubah menjadi wadah acak) agar tidak ada yang bisa comeback isinya
            'password' => Hash::make($request->password),
            //pengguna tak bisa memilih role (akses), jadi manual ditambahkan 'user'
            'role' => 'user'
        ]);

        if ($createuser) {
            //redirect() : memindahkan halaman, route : nama routing yang dituju
            // with() : mengirimkan session, biasanya untuk notifikasi
            return redirect()->route('login')->with('success', 'silahkan login');
        }else {
            //back() : kembali ke halaman sebelumnya
            return redirect()->back()->with('error', 'gagal, silahkan coba lagi');
        }
    }

    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email Harus Diisi',
            'password.required' => 'Password Harus Diisi'
        ]);
        // request() data yang diverifikasi
        $data = $request->only(['email', 'password']);
        // Auth : class laravel utk penangaan autentikasi
        // attempt() : method class auth utk
        if(Auth::attempt($data)) {
            if(Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success','Berhasil Login!');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success','Berhasil Login!');
            } else {
                return redirect()->route('home')->with('success','Berhasil Login!');
            }

        }
        else {
            return  redirect()->back()->with('gagal','Gagal, Silahkan login lagi');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'berhasil logout, silakan login kembali!');
    }

    public function exportUser()
    {
        $filename = 'data-user.xlsx';
        return Excel::Download(new UserExport, $filename);
    }


    public function trash()
    {
        //
        $userTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('userTrash'));
    }

    public function restore($id)
    {

        //
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.user.index')->with('success', 'Berhasil Mengembalikan data!');

    }

    public function permaDelete($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->route('admin.user.index')->with('success', 'Berhasil Menghapus data seutuhnya!');

    }


    public function datatables()
    {
        $users = User::query();

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('role', function($user) {
                // memberi role sesuai role di db
                if($user->role == 'admin'){
                    $role = '
                    <span class="badge bg-info">admin</span>
                    ';
                    return $role;
                }elseif($user->role == 'staff') {
                    $role = '
                    <span class="badge bg-success">admin</span>
                    ';
                    return $role;
                }else{
                    $role = '
                    <span class="badge bg-secondary">admin</span>
                    ';
                    return $role;
                }
            })
            ->addColumn('action', function($user){
                $btnEdit =
                '<a href="'. route('admin.user.edit', $user->id). '" class="btn btn-primary" >
                Edit</a>';
                $btnDelete =
                '
                <form action="'. route('admin.user.delete', $user->id). ' " method="POST" style="display:inline-block;">
                    '. csrf_field() . method_field('DELETE') .'
                    <button type="button" class="btn btn-danger">hapus</button>
                </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">'
                            .  $btnEdit . $btnDelete .
                        '</div>';
            })
            ->rawColumns(['role', 'action'])
            ->make(true);
    }
}
