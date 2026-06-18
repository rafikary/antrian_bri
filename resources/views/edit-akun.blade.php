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
                    <div class="breadcrumb-title pe-3">Update Akun</div>

                 
                </div>
                <!--end breadcrumb-->


                <div class="card radius-10">
                    <div class="card-body">
                      <form action="{{ route('akun.update',['akun'=>$akun->id]) }}" method="POST">
                        @method('PUT')
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama </label>
                            <input value="{{ $akun->name }}" required type="text" class="form-control" id="name" name="name">
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username </label>
                            <input value="{{ $akun->username }}" required type="text" class="form-control" id="username" name="username">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password </label>
                            <input  type="password" class="form-control" id="password" name="password">
                            <small class="form-text text-muted">Leave blank if not updating</small>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Pilih Role </label>
                            <select required class="form-control" id="role" name="role">
                                <option value="headadmin" {{ $akun->role == 'headadmin' ? 'selected' : '' }}>Admin pusat</option>
                                <option value="admin" {{ $akun->role == 'admin' ? 'selected' : '' }}>Admin Cabang</option>
                                <option value="teller" {{ $akun->role == 'teller' ? 'selected' : '' }}>Teller</option>
                                <option value="cs" {{ $akun->role == 'cs' ? 'selected' : '' }}>Cs</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="cabang" class="form-label">Pilih Cabang </label>
                            <select required  class="form-control" id="cabang" name="cabang_id">
                                @foreach ($cabang as $item)
                                    <option @if ($akun->cabang_id == $item->id) selected @endif value="{{ $item->id }}">{{ $item->nama_cabang }}</option>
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
