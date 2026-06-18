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
                    <div class="breadcrumb-title pe-3">Kelola Cabang</div>

                    <div class="ms-auto">
                        <div class="btn-group">
                            <a href="{{ route('cabang.create') }}" class="btn btn-outline-primary">Tambah Cabang</a>

                        </div>
                    </div>
                </div>
                <!--end breadcrumb-->


                <div class="card radius-10">
                    <div class="card-body">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <td>No</td>
                                    <td>Nama Cabang</td>
                                    <td>Status</td>
                                    <td>Aksi</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cabang as $value => $item)
                                    <tr>
                                        <td>{{ ++$value }}</td>
                                        <td>
                                            {{ $item->nama_cabang }}
                                        </td>
                                        <td>
                                            {{ $item->is_active?'Online':'Offline' }}

                                        </td>
                                        <td>
                                            <a href="{{ route('cabang.edit',['cabang'=>$item->id]) }}" class="btn btn-primary">
                                                Ubah
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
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
