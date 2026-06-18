<?php

namespace App\Http\Controllers;

use App\Models\Info;
use App\Models\Cabang;
use App\Models\Antrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    //
    function home()
    {
        $cabang_id = request('cabang_id');
        
    $countries = [];
    $dateTime = '';
     try {
        //code...
    
        // API Key dari Exchange Rate API
        $apiKey = 'd59f342e3f60bd896bf85eaf'; // Ganti dengan API Key milikmu

        // Ambil kurs mata uang dari USD
        $exchangeResponse = Http::get("https://v6.exchangerate-api.com/v6/$apiKey/latest/USD");

        // Ambil kurs mata uang ke IDR
        $exchangeData = $exchangeResponse->json();
        $timestamp = $exchangeData['time_last_update_unix'];
        $dateTime = \Carbon\Carbon::createFromTimestamp(timestamp: $timestamp)->setTimezone('UTC')->addHours(7)->format('Y-m-d H:i:s');
        $rates = $exchangeData['conversion_rates'] ?? [];
        $usdToIdr = $rates['IDR'] ?? 0; // Kurs USD ke Rupiah
        // Ambil daftar negara dan mata uangnya
        $countriesResponse = Http::get("https://restcountries.com/v3.1/all");
        $countriesData = $countriesResponse->json();
        $countries = [];
        foreach ($countriesData as $country) {
            if (isset($country['currencies'])) {
                foreach ($country['currencies'] as $currencyCode => $currency) {
                    $exchangeRate = $rates[$currencyCode] ?? 'N/A';

                    $countries[] = [
                        'flag' => $country['flags']['png'] ?? '', // Bendera Negara
                        'country_code' => $currencyCode ?? 'Unknown',
                        'conversion_rate' => is_numeric($exchangeRate) ? number_format($exchangeRate, 4) : 'N/A',
                        'nilai_rupiah' => is_numeric($exchangeRate) ? number_format($exchangeRate * $usdToIdr, 2) : 'N/A'
                    ];
                }
            }
        }
    } catch (\Throwable $th) {
        $countries = [];
        throw $th;
     }
    if ($cabang_id) {
        $cabang = Cabang::find($cabang_id);
        $runningText = Info::where('name','running text')->where('cabang_id',$cabang->id)->get();
        $video = Info::where('name','video')->where('cabang_id',$cabang->id)->first();
        $sukuBungaDeposito = Info::where('name','suku bunga deposito')->where('cabang_id',$cabang->id)->get();
        $sukuBungaGiro = Info::where('name','suku bunga giro')->where('cabang_id',$cabang->id)->get();
        $sukuBungaBritama = Info::where('name','suku bunga britama')->where('cabang_id',$cabang->id)->get();
        $sukuBungaSimpedes = Info::where('name','suku bunga simpedes')->where('cabang_id',$cabang->id)->get();
        return view('home',compact('countries','cabang_id','runningText','video','sukuBungaDeposito','sukuBungaGiro','sukuBungaBritama','sukuBungaSimpedes','dateTime'));
    } else {
        $cabang = Cabang::all();
        return view('home',compact('countries','cabang'));
    }
}

    function dashboard()
    {
        
        return view('dashboard');
    }
    function laporan() {
        $laporan = Antrian::all();
        return view('laporan');
    }
}
