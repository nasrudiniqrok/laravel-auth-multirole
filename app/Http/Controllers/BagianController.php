<?php

namespace App\Http\Controllers;

use App\Models\Bagian;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Http\Request;

class BagianController extends Controller
{
    public function index()
    {
        $bagian = Bagian::all();
        
        $title = 'Konfirmasi Hapus Data Bagian';
        $text = "Data Dihapus Secara Permanen, Lanjutkan?";
        confirmDelete($title, $text);
        return view("bagian.index", compact("bagian"));
    }
    
    public function show(String $id)
    {
        $bagian = Bagian::find($id);
        return view("bagian.show", compact("bagian"));
    }

    public function destroy(String $id){
        $bagian = Bagian::find($id);
        $bagian->delete();
        toast("Data Berhasil Dihapus!","success");
        return redirect()->route("bagian.index");
    }
}