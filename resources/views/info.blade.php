@extends('welcome')

@section('main')
    <div class="wrapper">
        @include('sidebar')
        @include('header')

        <div class="page-content-wrapper">
            <div class="page-content">

                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                    <div class="breadcrumb-title pe-3">Kelola Info</div>
                    <div class="ms-auto">
                        <div class="btn-group">
                            <a href="{{ route('info.create') }}" class="btn btn-outline-primary">Tambah Info</a>
                        </div>
                    </div>
                </div>

                <div class="card radius-10">
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <td>No</td>
                                    <td>Nama</td>
                                    <td>Cabang</td>
                                    <td>Value 1</td>
                                    <td>Value 2</td>
                                    <td>Aksi</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($info as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->cabang->nama_cabang }}</td>
                                        <td>
                                            @if($item->name == "video")
                                                <a target="_blank" href="/video/{{ $item->value1 }}">Lihat Video</a>
                                            @else
                                                {{ $item->value1 }}
                                            @endif
                                        </td>
                                        <td>{{ $item->value2}}</td>
                                        <td>
                                            <a href="{{ route('info.edit', $item->id) }}" class="btn btn-primary">Ubah</a>
                                            <form action="{{ route('info.destroy', $item->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
