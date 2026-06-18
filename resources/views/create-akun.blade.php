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
                    <div class="breadcrumb-title pe-3">Tambah Akun</div>

                 
                </div>
                <!--end breadcrumb-->


                <div class="card radius-10">
                    <div class="card-body">
                      <form action="{{ route('akun.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama </label>
                            <input required type="text" class="form-control" id="name" name="name">
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username </label>
                            <input required type="text" class="form-control" id="username" name="username">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password </label>
                            <input required type="password" class="form-control" id="password" name="password">
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Pilih Role </label>
                            <select required class="form-control" id="role" name="role">
                                <option value="headadmin">Admin pusat</option>
                                <option value="admin">Admin Cabang</option>
                                <option value="teller">Teller</option>
                                <option value="cs">Cs</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="cabang" class="form-label">Pilih Cabang </label>
                            <select required class="form-control" id="cabang" name="cabang_id">
                                @foreach ($cabang as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_cabang }}</option>
                                @endforeach
                                
                            </select>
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
