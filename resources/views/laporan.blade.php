@extends('welcome')
@section('main')
    <div class="wrapper">
        @include('sidebar')
        @include('header')

        <!-- start page content wrapper-->
        <div class="page-content-wrapper">
            <!-- start page content-->
            <div class="page-content">

                <!-- Tampilkan Pesan Error -->
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <!--start breadcrumb-->
                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                    <div class="breadcrumb-title pe-3">Laporan Antrian</div>
                    <div class="ps-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 p-0 align-items-center">
                               @if ($cabang_id)
                                   
                               <li class="breadcrumb-item active" aria-current="page">{{ $cabang_id->nama_cabang }}</li>
                               @endif
                            </ol>
                        </nav>
                        
                    </div>

                    <div class="ms-auto">
                        <div class="d-flex">
                            <!-- Form Filter Tanggal -->
                            <form action="{{ route('laporan.index') }}" method="GET" class="d-flex me-2">
                                @if (Auth::user()->role=='headadmin')
                                    
                                <select name="cabang_id" class="form-control me-2">
                                    <option value="">Pilih Cabang</option>
                                    @foreach ($cabang as $item)
                                    <option value="{{ $item->id }}"
                                        {{ request('cabang_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama_cabang }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @endif
                                <input type="date" name="start_date" class="form-control me-2"
                                    value="{{ request('start_date') }}">
                                <input type="date" name="end_date" class="form-control me-2"
                                    value="{{ request('end_date') }}">
                                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                            </form>

                            <!-- Tombol Download PDF -->
                            @if ($cabang_id)
                                
                            <a href="{{ route('laporan.cetak', ['start_date' => request('start_date'), 'end_date' => request('end_date'), 'download' => true]) }}"
                                class="btn btn-primary" style="max-height: fit-content">
                                Download PDF
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                <!--end breadcrumb-->

                <div class="card radius-10">
                    <div class="card-body">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <td>No Antrian</td>
                                    <td>Tujuan</td>
                                    <td>Status</td>
                                    <td>Jenis Antrian</td>
                                    <td>Waktu</td>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($laporan as $value => $item)
                                    <tr>
                                        <td>{{ ++$value }}</td>
                                        <td>{{ $item->relasi_tujuan ? $item->relasi_tujuan->name : '' }}</td>
                                        <td>{{ $item->status }}</td>
                                        <td>{{ $item->jenis_antrian }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m-d H:i:s') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada data dalam rentang waktu yang
                                            dipilih.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- end page content-->
        </div>
        <!-- end page content wrapper-->
    </div>
@endsection
