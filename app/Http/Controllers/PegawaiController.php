<?php

namespace App\Http\Controllers;

use App\Models\Bagian;
use Illuminate\Support\Str;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class PegawaiController extends Controller
{
    public function index()
    {
        $data = Pegawai::with('user')->get();
        return view('pegawai.index', compact('data'));
    }
    public function create(){
        $bagian = Bagian::all();
        return view('pegawai.create',compact('bagian'));
    }

    public function store(Request $request){
        $request->validate([
            'nama_pegawai' => 'required',
            'bagian_id' => 'required|exists:bagians,id',
            'email' => 'required|email|unique:users,email',
            'foto' => 'required|image|mimes:png,jpg,jpeg|max:2048',
            'nik' => 'required|numeric|unique:pegawais,nik',
            'alamat' => 'required',
            'umur' => 'required|numeric',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
        ],[
            'nama_pegawai.required' => 'Nama pegawai harus diisi',
            'bagian.required' => 'Bagian harus diisi',
            'nik.required' => 'NIK harus diisi',
            'nik.numeric' => 'NIK harus berupa angka',
            'nik.unique' => 'NIK sudah terdaftar',
            'alamat.required' => 'Alamat harus diisi',
            'umur.required' => 'Umur harus diisi',
            'umur.numeric' => 'Umur harus berupa angka',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa tanggal',
            'tempat_lahir.required' => 'Tempat lahir harus diisi',
            'jenis_kelamin.required' => 'Jenis Kelamin harus diisi',
            'jenis_kelamin.in' => 'Jenis kelamin harus laki-laki atau perempuan',
            'foto.required' => 'Foto harus di input',
            'foto.image' => 'Foto harus berupa foto',
            'email.required' => 'Email harus di input',
            'email.email' => 'Format email salah',

        ]);
        // Pegawai::create([
        //     'nama_pegawai' => $request->nama_pegawai,
        //     'nik' =>  $request->nik,
        //     'alamat' => $request->alamat,
        //     'umur' => $request->umur,
        //     'tanggal_lahir' => $request->tanggal_lahir,
        //     'tempat_lahir' => $request->tempat_lahir,
        //     'jenis_kelamin' => $request->jenis_kelamin,
        // ]);

        $foto = $request->file('foto');
        $fileName = Str::uuid().'.'.$foto->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('foto_pegawai', $foto, $fileName);

        $newRequest = $request->all();
        $newRequest['foto'] = $fileName;

        $newData = Pegawai::create($newRequest);
        $user = User::create
        ([
            'name'=> $newData->nama_pegawai,
            'email'=> $request->email,
            'password' => Hash::make('password'),
            'pegawai_id' => $newData->id,
            'role_id' => 2,
        ]);
        
        $newData->user_id = $user->id;
        $newData->save();

        Alert::success('Berhasil', 'Data Berhasil Ditambahkan');
        return redirect()->route('pegawai.index');
    }

    public function edit(String $id)
    {
        $pegawai = Pegawai::find($id);
        $bagian = Bagian::all();
        return view('pegawai.edit',compact('pegawai', 'bagian'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nama_pegawai' => 'required',
            'nik' => 'required|numeric|unique:pegawais,nik,'.$pegawai->id,
            'alamat' => 'required',
            'umur' => 'required|numeric',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'foto' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'email' => 'required|email|unique:users,email',
        ],[
            'nama_pegawai.required' => 'Nama pegawai harus diisi',
            'nik.required' => 'NIK harus diisi',
            'nik.numeric' => 'NIK harus berupa angka',
            'nik.unique' => 'NIK sudah terdaftar',
            'alamat.required' => 'Alamat harus diisi',
            'umur.required' => 'Umur harus diisi',
            'umur.numeric' => 'Umur harus berupa angka',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa tanggal',
            'tempat_lahir.required' => 'Tempat lahir harus diisi',
            'jenis_kelamin.required' => 'Jenis Kelamin harus diisi',
            'jenis_kelamin.in' => 'Jenis kelamin harus laki-laki atau perempuan',
            'email.required' => 'Email harus di input',
            'email.email' => 'Format email salah',
            'email.unique' => 'Email sudah terdaftar',
        ]);

        #memasukkan update semua data
        // $pegawai->update($request->all());

        #mengupdate data tertentu
        // $pegawai->update([
        //     'nama_pegawai' => $request->nama_pegawai,
        //     'alamat' => $request->alamat,
        //     'umur' => $request->umur,
        //     'tanggal_lahir' => $request->tanggal_lahir,
        //     'tempat_lahir' => $request->tempat_lahir,
        //     'jenis_kelamin' => $request->jenis_kelamin,
        // ]);

        $fileName = $pegawai->foto;
        $foto = $request->file('foto');

        if ($foto) {
            $fileName = Str::uuid().'.'.$foto->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('foto_pegawai', $foto, $fileName);
        } else {
            $fileName = $pegawai->foto;
        }

        if($pegawai->user_id == null){
            $id_user = User::where('pegawai_id', $pegawai->id)->first();
            $user = $id_user->id;
        } else {
            $user = $pegawai->user_id;
        }

        $newRequest = $request->except('nik');
        $newRequest['user_id'] = $user;
        $newRequest['foto'] = $fileName;

        #mengupdate data kecuali field nik
        $pegawai->update($newRequest);
        User::where('pegawai_id', $pegawai->id)->update(['email' => $request->email]);

        toast('Data Berhasil Dirubah','success');
        return redirect()->route('pegawai.index');
    }

    public function destroy(String $id){
        // Pegawai::destroy($id);
        $pegawai = Pegawai::find($id);
        $user = User::where('pegawai_id', $id)->first();


        if($pegawai->foto != null && $pegawai->foto  != 'default-foto.jpg'){
            Storage::disk('public')->delete('foto_pegawai/'.$pegawai->foto);
        }
        $pegawai->delete();
        $user->delete();

        Alert::success('Berhasil','Data Berhasil Dihapus');
        return redirect()->route('pegawai.index');
    }

}
