<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Detail;
use App\Models\Member;
use App\Models\Penjualan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualan = Penjualan::with(['user', 'member'])->get();
        return view("home.penjualan.index", compact("penjualan"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all();
        $user = User::all();
        $member = Member::where("status", 'aktif')->orWhere('nama', 'no_name')->get();

        return view('home.penjualan.create', compact('member','user','barang'));
    }



    private function generateBon()
    {
        $last = Penjualan::orderBy("no_bon","desc")->first();

        if(!$last){
            return 'BON001';
        }

        $lastNumber =(int) substr($last->no_bon,3);
        $nextNumber  = $lastNumber + 1;

        return 'BON' . str_pad($nextNumber,3,'0', STR_PAD_LEFT) ;
    }

    private function generateKD()
    {
        $last = Detail::orderBy("kd_detail","desc")->first();

        if(!$last){
            return 'DET001';
        }

        $lastNumber =(int) substr($last->kd_detail,3);
        $nextNumber  = $lastNumber + 1;

        return 'DET' . str_pad($nextNumber,3,'0', STR_PAD_LEFT) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tgl'=> 'required|date',
            'diskon' => 'nullable|min:0|max:100',
            'bayar' => 'required|numeric|min:0',
            'items_json'=> 'required|json',
        ]);

        $items = json_decode($request->items_json, true);
        if(!is_array($items)){
            return redirect()->route('penjualan.create')->withInput()->with('error','json invalid');
        }

        //cek stok
        foreach( $items as $it ){
            $kd = $it['kd'] ?? null;
            $qty = isset($it['qty']) ? (int) $it['qty'] : 0;

            $barang = Barang::where('kd_barang', $kd)->first();
            if(!$barang ){
            return redirect()->route('penjualan.create')->withInput()->with('error','data barang '. $kd . ' tidak ada');
            }
            if( $barang->stok < $qty  ){
            return redirect()->route('penjualan.create')->withInput()->with('error','stok ' . $barang->nama_barang .' tidak cukup tersisa ' . $barang->stok);
            }
        }

        DB::beginTransaction();
        try {



            //hitung total
            $total = 0 ;
            foreach( $items as $it ){
            $qty = isset($it['qty']) ? (int) $it['qty'] : 0 ;
            $price = isset($it['price']) ? (float) $it['price'] :0;
            $total += $qty * $price;
            }

            //ambil diskon
            $userPctDiskon = (float) $request->input('diskon');
            if($userPctDiskon < 0) $userPctDiskon = 0;
            if( $userPctDiskon > 100) $userPctDiskon = 100;

            $member = Member::find($request->id_member);
            //pengecekna dikson khusus member
            if( $userPctDiskon > 0 ){
                if(strtolower($member->member) != 'yes'){
                    DB::rollBack();
                    return redirect()->route('penjualan.create')->withInput()->with('error', 'diskon hanya khusus member');
                }
            }

            //logika ligma %
            $effetivePct = $userPctDiskon ;
            if($request->filled('id_member')){
                $member = Member::find($request->id_member);
                if( $member && $member->member && strtolower($member->member) === 'yes' ){
                    if($userPctDiskon < 95){
                        $effetivePct = min(100, $userPctDiskon + 5);
                    }else{
                        $effetivePct = $userPctDiskon ;
                    }
                }
            }

            //larang diskon 100
            if($effetivePct >= 100){
                DB::rollBack();
                return redirect()->route('penjualan.create')->withInput()->with('error','diskon tidak boleh 100% rugi lah ');
            }

            //hitung nominal diskon
            $diskonNominal =(int) round($total * ($effetivePct/100));
            $totalAkhir = $total - $diskonNominal;

            //validasi pembayaran \
            if($request->bayar < $totalAkhir){
                DB::rollBack();
                return redirect()->route('penjualan.create')->withInput()->with('error','pembayaran kurang masukan nominal yg sesuai');
            }


            //masukin data
            $nobon = $this->generateBon();

            $penjualan = Penjualan::create([
            'no_bon' => $nobon,
            'id_kasir' => Auth::id(),
            'id_member' => $request->id_member,
            'tgl'=> $request->tgl,
            'diskon' => $effetivePct,
            'total'=> $totalAkhir,
            'bayar' => $request->bayar,
            'kembalian' => $request->bayar - $totalAkhir
            ]);

            foreach( $items as $it ){
            $kd = $it['kd'] ?? null ;
            $qty = isset($it['qty']) ? (int) $it['qty'] : 0 ;
            $price = isset($it['price']) ? (float) $it['price'] :0;
            $total = $qty * $price;
            $kdDetail = $this->generateKD();

            Detail::create([
                'kd_detail' => $kdDetail,
                'no_bon' => $penjualan->no_bon,
                'kd_barang' => $kd,
                'harga' => $total,
                'jumlah' => $qty,
            ]);

            if($kd){
                Barang::where('kd_barang', $kd)->decrement('stok', $qty);
            }
        }

        DB::commit();
        return redirect()->route('penjualan.index')->with('success','data berhasil ditambah');

        } catch(\Exception $e) {
            DB::rollBack();
            Log::error('penjualan store error ' . $e->getMessage(), ['trace'=>$e->getTraceAsString()]);
            return redirect()->route('penjualan.create')->withInput()->with('error', 'terjadi kesalahan '  . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */


    public function cetakStruk($no_bon)
    {
        $penjualan = Penjualan::with(['user', 'member', 'details.barang'])->where('no_bon', $no_bon)->firstOrFail();
        $pdf = Pdf::loadView('home.penjualan.struk', compact('penjualan'))->setPaper([0,0,226.77,600], 'portrait');
        return $pdf->stream('struk-' . $penjualan->no_bon .'.pdf' );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penjualan = Penjualan::with('details.barang')->findOrFail( $id );

        foreach($penjualan->details as $detail){
            if($detail->barang){
                $detail->barang->increment('stok', $detail->jumlah);
            }
        }

        $penjualan->details()->delete();
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success','data berhasil dihapus');
    }
}
