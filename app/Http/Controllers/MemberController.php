<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $member = Member::all();

        foreach($member as $m){
            if($m->tgl_daftar && $m->tgl_daftar > date('Y-m-d')){
                if($m->status != 'tidak'){
                    $m->update(['status'=> 'tidak']);
                }
            }elseif($m->tgl_berakhir && $m->tgl_berakhir < date("Y-m-d")) {
                if($m->status != 'tidak'){
                    $m->update(['status'=> 'tidak']);
                }
            }elseif($m->tgl_berakhir && $m->tgl_berakhir >= date('Y-m-d')) {
                if($m->status != 'yes'){
                    $m->update(['status' => 'aktif']);
                }
            }

                //hitung sisa akhir
                $today = Carbon::today();
                $expired = Carbon::parse($m->tgl_berakhir);
                $start = Carbon::parse($m->tgl_daftar);


        // hitung sisa hari
            if($start > $today){
                $lama_aktif = null;
        }else{
        $m->sisa_hari = $today->diffInDays($expired, false);
        }
        
        }

        return view("home.member.index", compact("member"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("home.member.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "nama"=> "required|max:100",
            "no_tlp"=> "required|max:16",
            "tgl_daftar"=> "required|date",
            "lama_aktif"=> "required|numeric|min:1",

        ]);

         Member::create([
            "nama"=> $request->nama,
            "no_tlp"=> $request->no_tlp,
            "tgl_daftar"=> $request->tgl_daftar,
            "tgl_berakhir" => Carbon::parse($request->tgl_daftar)->addDays($request->lama_aktif * 30),
        ]);

        return redirect()->route("member.index")->with("success","data berhasil ditambah");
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
        $member = Member::find($id);
        return view("home.member.edit", compact("member"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "nama"=> "required|max:100",
            "no_tlp"=> "required|max:16",
            "tgl_daftar"=> "required|date",
            "lama_aktif"=> 'required|numeric|min:1'
        ]);

        Member::find($id)->update(  [
            "nama"=> $request->nama,
            "no_tlp"=> $request->no_tlp,
            "tgl_daftar"=> $request->tgl_daftar,
            "tgl_berakhir" => Carbon::parse($request->tgl_daftar)->addDays($request->lama_aktif *30),
        ]);

        return redirect()->route("member.index")->with("success","data berhasil diubah");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member = Member::find($id);
        $member->delete();

        return redirect()->route("member.index")->with("success","data berhasil dihapus");
    }


public function tombolMember($id)
{
    $member = Member::find($id);
    $member->update(['tgl_berakhir' =>  Carbon::parse($member->tgl_berakhir)->addDays(30) ]);
    return redirect()->route('member.index')->with('success','masa aktif member '. $member->nama . ' sudah ditambah sebanyak 30 hari');
}


}


