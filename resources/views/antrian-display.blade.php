@extends('welcome')
@section('main')
<div class="antrian-wrapper justify-content-center  d-flex align-items-center">
    @if ($cabang_id)
        
    <div class="">
        <h1 class="mb-5">Silahkan mengambil nomer antrian</h1>
        <div class="d-flex justify-content-around ">
            <form action="{{ route('get-antrian') }}" method="POST">
                @csrf
                <input type="hidden" name="cabang_id" value="{{ $cabang_id }}">
                <input type="hidden" name="jenis_antrian" value="teller">
                <button type="submit" class="btn btn-lg btn-primary btn-antri">Teller</button>
            </form>
            <form action="{{ route('get-antrian') }}" method="POST">
                @csrf
                <input type="hidden" name="cabang_id" value="{{ $cabang_id }}">
                <input type="hidden" name="jenis_antrian" value="cs">
                <button type="submit" class="btn btn-lg btn-primary btn-antri">Customer Service</button>
            </form>
        
        </div>
    </div>
    @else
    <div class="">
        <h1 class="mb-5">Silahkan memilih cabang</h1>
        <div class="d-flex justify-content-center gap-5 ">
            @foreach ($cabang as $item)
            <a href="/antrian?cabang_id={{ $item->id }}" class="btn btn-lg btn-primary ">{{ $item->nama_cabang }}</a>
            @endforeach
        
        </div>
    </div>
    @endif


        
</div>
@endsection