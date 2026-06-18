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
                    <div class="breadcrumb-title pe-3">Tambah Info</div>


                </div>
                <!--end breadcrumb-->


                <div class="card radius-10">
                    <div class="card-body">
                        <form enctype="multipart/form-data" action="{{ route('info.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Jenis info </label>
                                <select class="form-select" name="name" id="jenis_info">
                                    <option value="running text">Running Text</option>
                                    <option value="suku bunga giro">Suku Bunga Giro</option>
                                    <option value="suku bunga deposito">Suku Bunga Deposito</option>
                                    <option value="suku bunga simpedes">Suku Bunga Simpedes</option>
                                    <option value="suku bunga britama">Suku Bunga Britama</option>
                                    <option value="video">Video</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="cabang_id" class="form-label">Cabang </label>
                                <select name="cabang_id"  id="cabang_id" class="form-select">
                                    @foreach ($cabang as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_cabang }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="info-value-container">
                                <div class="mb-3">
                                    <label for="value1" class="form-label">Value 1 </label>
                                    <input  type="text" class="form-control" id="value1" name="value1">
                                </div>
                                <div class="mb-3">
                                    <label for="value2" class="form-label">Value 2 </label>
                                    <input  type="text" class="form-control" id="value2" name="value2">
                                </div>
                            </div>
                            <div id="info-video-container" class="d-none mb-3"> 
                                <input type="file" name="video1" id="video1" class="form-control" accept="video/*"  onchange="checkFileSize(this)">
                                <small id="file-size-error" class="text-danger" style="display:none;">File size exceeds 100MB</small>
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
@push('script')
    <script>
        $(document).ready(function() {
            $('#jenis_info').on('change', function() {
            if (this.value == 'video') {
                $('#info-value-container').addClass('d-none');
                $('#info-video-container').removeClass('d-none');
            } else {
                $('#info-value-container').removeClass('d-none');
                $('#info-video-container').addClass('d-none');
            }
            });
        });
        const checkFileSize = (input) => {
            if (input.files[0].size > 100000000) {
                $('#file-size-error').show();
                input.value = '';
            } else {
                $('#file-size-error').hide();
            }
        }
    </script>
@endpush
