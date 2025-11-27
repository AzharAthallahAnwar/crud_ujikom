<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return view("home.barang.index", compact("barang"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("home.barang.create");
    }

    private function generateKdBarang()
    {
        $last = Barang::orderBy("kd_barang","desc")->first();

        if(!$last){
            return 'BRG001';
        }

        $lastNumber =(int) substr($last->kd_barang,3);
        $nextNumber  = $lastNumber + 1;

        return 'BRG' . str_pad($nextNumber,3,'0', STR_PAD_LEFT) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "nama_barang"=> "required|max:100",
            "harga_barang"=> "required|numeric",
            "stok"=> "required|numeric",
            "photo" => "required|image|mimes:png,jpg,jpeg|max:2084"
        ]);

        $path = null;
        if( $request->hasFile("photo") ){
            $path = $request->file("photo")->store("barang","public");
        }

        $kd_barang = $this->generateKdBarang();
        Barang::create([
            "kd_barang"=> $kd_barang,
            "nama_barang"=> $request->nama_barang,
            "harga_barang"=> $request->harga_barang,
            "stok" => $request->stok,
            "photo"=> $path
        ]);


        return redirect()->route("barang.index")->with("success","data berhasil ditambah");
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
        $barang = Barang::find($id);
        return view('home.barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "nama_barang"=> "required|max:100",
            "harga_barang"=> "required|numeric",
            "stok"=> "required|numeric",
            "photo" => "nullable|image|mimes:png,jpg,jpeg|max:2084"
        ]);

        $barang = Barang::find($id);

        if( $request->hasFile("photo") ){
            if($barang->photo && Storage::disk("public")->exists($barang->photo)){
                Storage::disk("public")->delete($barang->photo);

                $path = $request->file("photo")->store("barang","public");
        }

      }else{
        $path = $barang->photo;
      }
        $barang->update([
            "nama_barang"=> $request->nama_barang,
            "harga_barang"=> $request->harga_barang,
            "stok" => $request->stok,
            "photo"=> $path
        ]);


        return redirect()->route("barang.index")->with("success","data berhasil diubah");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_kasir)
    {
        $barang = Barang::find($id_kasir);

        if($barang->photo){
            Storage::disk("public")->delete($barang->photo);
        }

        $barang->delete();

        return redirect()->route("barang.index")->with("success","data berhasil dihapus");
    }
}
