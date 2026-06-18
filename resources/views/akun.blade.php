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
                    <div class="breadcrumb-title pe-3">Kelola Akun</div>

                    <div class="ms-auto">
                        <div class="btn-group">
                            <a href="{{ route('akun.create') }}" class="btn btn-outline-primary">Tambah Akun</a>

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
                                    <td>Role</td>
                                    <td>Nama</td>
                                    <td>Username</td>
                                    <td>Cabang</td>
                                    <td>Aksi</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($akun as $value => $item)
                                    <tr>
                                        <td>{{ ++$value }}</td>
                                        <td>{{ $item->role }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->username }}</td>
                                        <td>{{ $item->cabang->nama_cabang }}</td>
                                        <td>
                                            <a href="{{ route('akun.edit',['akun'=>$item->id]) }}" class="btn btn-primary">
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
