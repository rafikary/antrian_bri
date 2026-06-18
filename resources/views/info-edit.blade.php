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
                    <div class="breadcrumb-title pe-3">Update Info</div>
                </div>
                <!--end breadcrumb-->

                <div class="card radius-10">
                    <div class="card-body">
                        <form action="{{ route('info.update', ['info' => $info->id]) }}" method="POST">
                            @method('PUT')
                            @csrf
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input value="{{ $info->name }}" required type="text" class="form-control" id="name" name="name">
                            </div>

                            <div class="mb-3">
                                <label for="value1" class="form-label">Value 1</label>
                                <input value="{{ $info->value1 }}" required type="text" class="form-control" id="value1" name="value1">
                            </div>

                            <div class="mb-3">
                                <label for="value2" class="form-label">Value 2</label>
                                <input value="{{ $info->value2 }}" required type="text" class="form-control" id="value2" name="value2">
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>

            </div>
            <!-- end page content-->
        </div>
        <!-- end page content wrapper-->
    </div>
@endsection
