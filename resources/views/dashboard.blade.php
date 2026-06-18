@extends('welcome')

@section('main')
    <div class="wrapper">

        @include('sidebar')
        @include('header')

        <!-- Start page content wrapper -->
        <div class="page-content-wrapper">
            <!-- Start page content -->
            <div class="container mt-4">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card mt-4 shadow-sm border-0">
                            <div class="card-body text-center">
                                <h2 class="fw-bold text-primary">Selamat Datang, Admin! 👋</h2>
                                <p class="text-muted">Kelola sistem dengan bijak dan tetap semangat! 🚀</p>
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End page content -->
        </div>
        <!-- End page content wrapper -->

    </div>
@endsection
