@extends('welcome')
@section('main')
    <div class="fixed-top">
        <div class="ms-auto p-3" style="width: fit-content">
            <a href="{{ route('logout') }}" class="btn btn-primary">
                Logout
            </a>
        </div>
    </div>

    <div class="antrian-wrapper justify-content-center  d-flex align-items-center">

        @if ($antrian)
            <form action="{{ route('call-antrian') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="" value="{{ $antrian->id }}">
                <input type="text" class="d-none" name="status" id="status">
                <div class="card p-3">
                    <h1 class="mb-5">{{ $antrian->tujuan ? 'Anda sedang melayani' : 'Nomer antrian sekarang' }}</h1>
                    <h1 class="mb-5 text-center">
                        {{ $antrian->jenis_antrian == 'cs' ? 'B' : 'A' }}
                        {{ str_pad($antrian->nomor, 2, '0', STR_PAD_LEFT) }}
                    </h1>
                    @if (!$antrian->tujuan)
                        <div onclick="submit('menunggu')" class="mb-4 btn btn-lg btn-primary ">Call</div>
                    @else
                        <div onclick="recall()" class="mb-4 btn btn-lg btn-primary ">Recall</div>
                        <div onclick="submit('selesai')" class="mb-4 btn btn-lg btn-primary ">Dilayani</div>
                        <div onclick="submit('batal')" class="mb-4 btn btn-lg btn-primary ">Tidak Dilayani</div>
                    @endif

                </div>

            </form>
            @push('script')
                <script>
                    function recall() {

                        $.ajax({
                            type: "post",
                            url: "{{ route('recall-antrian') }}",
                            data: {
                                id: "{{ $antrian->id }}",
                                is_recall: true,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                Lobibox.notify('success', {
                                    pauseDelayOnHover: true,
                                    continueDelayOnInactiveTab: false,
                                    position: 'center top',
                                    size: 'mini',
                                    msg: 'Berhasil memanggil kembali antrian',
                                    icon: 'bx bx-check-circle',
                                })
                                // location.reload();
                            }
                        });
                    }
                </script>
            @endpush
        @else
            <h1>Belum ada antrian hari ini</h1>
        @endif



    </div>
@endsection
@push('script')
    <script>
        setTimeout(() => {
            location.reload();
        }, 10000);

        function submit(status) {
            // console.log(status);
            // return;
            document.getElementById('status').value = status
            document.querySelector('form').submit()
        }
    </script>
@endpush
