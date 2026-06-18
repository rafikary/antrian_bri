@extends('welcome')
@section('main')
    <div class="wrapper">
        @include('sidebar')
        @include('header')
        <!-- start page content wrapper-->
        <div class="page-content-wrapper">
            <!-- start page content-->
            <div class="page-content">

                <!--start breadcrumb-->
                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                    <div class="breadcrumb-title pe-3">Ubah Cabang</div>

                </div>
                <!--end breadcrumb-->


                <div class="card radius-10">
                    <div class="card-body">
                      <form action="{{ route('cabang.update',['cabang'=>$cabang->id]) }}" method="POST">
                        @method('PUT')
                        @csrf
                        <div class="mb-3">
                            <label for="nama_cabang" class="form-label">Nama Cabang</label>
                            <input value="{{ $cabang->nama_cabang }}" type="text" class="form-control" id="nama_cabang" name="nama_cabang">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                      </form>
                    </div>
                </div>



            </div>
            <!-- end page content-->
        </div>
        <!-- end page content wrapper-->
    </div>
@endsection
