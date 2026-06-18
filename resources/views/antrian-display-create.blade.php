@extends('welcome')
@section('main')
    <div class="antrian-wrapper ">
        <div class="mx-auto" style="width: fit-content" >
            <h1 class="mb-5">Nomor antrian anda :</h1>
            @php
                $no = str_pad($nomor, 2, '0', STR_PAD_LEFT);
                $prefix = $jenis_antrian == 'cs' ? 'B' : 'A';
            @endphp
            <button type="button" class="w-100 btn btn-lg btn-outline-primary btn-antri">{{ $prefix . ' ' . $no }}</button>

            <a href="{{ route('get-antrian',['cabang_id'=>$cabang_id]) }}" class="btn btn-lg btn-primary w-100 mt-5">Ambil Antrian</a>
        </div>




    </div>
@endsection
@push('script')
    <script>
        setTimeout(function() {
            window.location.href = "{{ route('get-antrian',['cabang_id'=>$cabang_id]) }}";
        }, 5000);
    </script>
@endpush
