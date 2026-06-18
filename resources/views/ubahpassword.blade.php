@extends('welcome')

@section('main')
    <div class="wrapper">
        @include('sidebar')
        @include('header')

        <!-- start page content wrapper -->
        <div class="page-content-wrapper">
            <!-- start page content -->
            <div class="page-content">

                <!-- Breadcrumb -->
                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                    <div class="breadcrumb-title pe-3">Ubah Password</div>
                </div>
                <!-- End Breadcrumb -->

                <div class="card radius-10">
                    <div class="card-body">
                        <!-- Menampilkan pesan sukses atau error -->
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Password Lama</label>
                                <input required type="password" class="form-control" id="current_password" name="current_password">
                            </div>

                            <div class="mb-3">
                                <label for="new_password" class="form-label">Password Baru</label>
                                <input required type="password" class="form-control" id="new_password" name="new_password">
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                                <input required type="password" class="form-control" id="confirm_password" name="confirm_password">
                            </div>

                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </form>
                    </div>
                </div>

            </div>
            <!-- end page content -->
        </div>
        <!-- end page content wrapper -->
    </div>
@endsection
