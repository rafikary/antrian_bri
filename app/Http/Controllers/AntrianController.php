<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Antrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreAntrianRequest;
use App\Http\Requests\UpdateAntrianRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{
    function display() {
        $cabang = Cabang::all();
        $cabang_id = request('cabang_id');
        return view('antrian-display', compact('cabang', 'cabang_id'));
    }
    function displayPost(Request $request) {
        try {
          $validated =  $request->validate([
                'cabang_id' => 'required|exists:cabangs,id',
                'jenis_antrian'=> 'required|in:cs,teller'
            ]);
                # code...
                $antrian = Antrian::where('cabang_id', $validated['cabang_id'])
                    ->where('jenis_antrian', $validated['jenis_antrian'])
                    ->whereDate('created_at', now()->toDateString())
                    ->orderBy('nomor', 'desc')
                    ->first();
                if (!$antrian) {
                    # code...
                    $newAntrian = Antrian::create([
                        'cabang_id' => $validated['cabang_id'],
                        'nomor' => 1,
                        'jenis_antrian' => $validated['jenis_antrian'],
                    ]);
                }else{
                    $newAntrian = Antrian::create([
                        'cabang_id' => $validated['cabang_id'],
                        'nomor' => $antrian->nomor + 1,
                        'jenis_antrian' => $validated['jenis_antrian'],
                    ]);
                }
                return redirect()->route('get-antrian-display', ['cabang_id' => $validated['cabang_id'],'nomor' => $newAntrian->nomor, 'jenis_antrian' => $validated['jenis_antrian']]);

        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->back()->with('error', 'Failed to create Antrian: ' . $th->getMessage());
        }
    }
    function displayCreate() {
        $cabang_id = request('cabang_id');
        $nomor = request('nomor');
        $jenis_antrian = request('jenis_antrian');

        return view('antrian-display-create', compact('cabang_id', 'nomor', 'jenis_antrian'));
    }

    function callAntrian() {
        
        $antrian = Antrian::where('jenis_antrian',Auth::user()->role)->whereDate('created_at',now()->toDateString())->where('status', 'menunggu')->where('tujuan',Auth::user()->id)->first();
        if(!$antrian){
            $antrian = Antrian::where('jenis_antrian',Auth::user()->role)->whereDate('created_at',now()->toDateString())->where('status', null)->where('tujuan',null)->first();
        }
        
        return view('call-antrian-display', compact('antrian'));
    }
    function callAntrianPost(Request $request) {
        try {
            // dd($request->all());
            $validated = $request->validate([
                'id' => 'required|exists:antrians,id',
                'status'=> 'required|in:menunggu,selesai,batal',
            ]);
            $antrian = Antrian::find($validated['id']);
            if ($antrian->tujuan && $antrian->tujuan != Auth::id()) {
                return redirect()->back()->with('error', 'Antrian has been called by another teller / cs');
            }
            
            $antrian->status = $validated['status'];
            $antrian->tujuan = Auth::id();
            $antrian->save();
            return redirect()->route('call-antrian')->with('success', 'Antrian has been called');
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->back()->with('error', 'Failed to call Antrian: ' . $th->getMessage());
        }
    }
    function recallAntrianPost(Request $request) {
        try {
            $validated = $request->validate([
                'id' => 'required|exists:antrians,id',
                'is_recall'=> 'required',
            ]);
            // dd($validated);
            $validated['is_recall'] = $validated['is_recall'] ? true : false;
            $antrian = Antrian::find($validated['id']);
            $antrian->is_recall = $validated['is_recall'];
            $antrian->save();
            return response()->json(['message' => 'Antsrian has been recalled']);

        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    function sseAntrian(Request $request, $cabang_id) {
        $response = new StreamedResponse(function () use($cabang_id) {
            while (true) {
                $antrian_cs = DB::table('antrians')
                ->join('users', 'antrians.tujuan', '=', 'users.id')
                ->select('antrians.nomor', 'users.name as tujuan_name','antrians.is_recall','antrians.id')
                ->where('antrians.cabang_id',$cabang_id)
                ->whereDate('antrians.created_at',now()->toDateString())
                ->where('antrians.status', 'menunggu')
                ->where('antrians.jenis_antrian', 'cs')
                ->get();
                $antrian_teller = DB::table('antrians')
                ->join('users', 'antrians.tujuan', '=', 'users.id')
                ->select('antrians.nomor', 'users.name as tujuan_name','antrians.is_recall','antrians.id')
                ->where('antrians.cabang_id',$cabang_id)
                ->whereDate('antrians.created_at',now()->toDateString())
                ->where('antrians.status', 'menunggu')
                ->where('antrians.jenis_antrian', 'teller')
                ->get();
                $antrian = [
                    'cs' => $antrian_cs,
                    'teller' => $antrian_teller
                ];
                
                echo "data: " . json_encode($antrian) . "\n\n";
                ob_flush();
                flush();
                sleep(3);
            }
        });
        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache');
        $response->headers->set('Connection', 'keep-alive');
        return $response;
    }
   
}
