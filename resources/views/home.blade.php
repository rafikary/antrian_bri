@extends('welcome')

@section('main')
    @if (isset($cabang_id))
        <div class="d-flex p-1">
            <div class="col-3 bg-blue" style="max-height: 1000px;height: 100vh;">
                <div class="p-3">
                    <h6 class="text-light text-center ">
                        INFORMASI KURS
                    </h6>
                    <h6  class="text-center text-light">{{ $dateTime }}</h6>
                </div>
                <table id="head_kurs_table" style="margin-bottom: 0" class="table ">
                   
                    <tr>
                        <th>&nbsp;</th>
                        <th>KURS</th>
                        <th>JUAL</th>
                        <th>BELI</th>
                    </tr>
                </table>
                <div id="table-container">
                    <table class="table table-bordered border-secondary text-light bg-dark">
                        @foreach ($countries as $index => $country)
                            <tr>
                                <th style="width:100px">
                                    <img src="{{ $country['flag'] }}" width="30" alt="{{ $country['country_code'] }}">
                                </th>
                                <th style="width:100px">

                                    {{ $country['country_code'] }}
                                </th>
                                <th style="width:100px">{{ $country['conversion_rate'] }}</th>
                                <th style="width:100px">
                                    <p>
                                        {{ $country['nilai_rupiah'] }} IDR
                                    </p>
                                </th>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
            <div class="col-6 ">
                @if ($video)
                    
                <video class='video-player' width='100%' autoplay loop controls>
                    <source src='{{ asset('/video/'.$video->value1??"") }}' type='video/mp4'>
                    <!--<source src="file:///C:/Users/zazhaf/Downloads/avengersinfinitywar2018webdl720.MP4">-->
                    Your browser does not support the video tag.
                </video>
                @else
                <h1>Video belum di upload</h1>
                @endif
                {{-- <iframe  allow="autoplay; encrypted-media" width="100%" height="50%"  src="https://www.youtube.com/embed/eCnzeKkJY4c?si=fUC5cTqadDXQGoiD" frameborder="0"></iframe> --}}
                <div class="d-flex gap-1 text-center text-light overflow-hidden">
                    <div class="col-6" id="giro">
                        <div class="bg-orange p-1">
                            <div style="font-weight:bold">
                                SUKU BUNGA GIRO
                            </div>
                        </div>
                        <table class="table border border-light bg-primary text-white">
                            @foreach ($sukuBungaGiro as $item)
                                <tr>
                                    <td>{{ $item->value1 }}</td>
                                    <td class="border border-light">{{ $item->value2 }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                    <div class="col-6" id="deposito">
                        <div class="bg-orange p-1">
                            <div style="font-weight:bold">
                                SUKU BUNGA DEPOSITO
                            </div>
                        </div>
                        <table class="table border border-light bg-primary text-white">
                            @foreach ($sukuBungaDeposito as $item)
                                <tr>
                                    <td>{{ $item->value1 }}</td>
                                    <td class="border border-light">{{ $item->value2 }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                    <div class="col-6 " id="simpedes">
                        <div class="bg-orange p-1">
                            <div style="font-weight:bold">
                                SUKU BUNGA SIMPEDES
                            </div>
                        </div>
                        <table class="table border border-light bg-primary text-white">
                            @foreach ($sukuBungaSimpedes as $item)
                                <tr>
                                    <td>{{ $item->value1 }}</td>
                                    <td class="border border-light">{{ $item->value2 }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                    <div class="col-6 " id="britama">
                        <div class="bg-orange p-1 text-center">
                            <div style="font-weight:bold">
                                SUKU BUNGA BRITAMA
                            </div>
                        </div>
                        <table class="table border border-light bg-primary text-white">
                            @foreach ($sukuBungaBritama as $item)
                                <tr>
                                    <td>{{ $item->value1 }}</td>
                                    <td class="border border-light">{{ $item->value2 }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-3 bg-dark" style="max-height: 1000px;height: 100vh;">
                <img src="/image/bri-banner.jpg" alt="bri" width="100%">
                <div class=" text-light p-3">
                    <h1 class="text-center">
                        Nomor Antrian
                    </h1>
                    <div id="antrianContainer"></div>

                </div>
            </div>
        </div>
        <div class="fixed-bottom  m-1 border border-light text-light d-flex" style="height: fit-content;">
            @foreach ($runningText as $item)
                <marquee behavior="scroll" direction="left" scrollamount="5" class="text-light col-11 bg-dark"
                    style="text-align: center;font-size:30px">
                    {{ $item->value1 }} {{ $item->value2 }}
                </marquee>
            @endforeach
            <div class="col-1 bg-primary">

                <div id="currentDateTime" class="text-center "></div>
            </div>

        </div>
        @push('script')
            <script>
                let lastCs = [],
                    lastTeller = [];

                function updateTime() {
                    const now = new Date();
                    const date = now.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric'
                    });
                    const time = now.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    }).replace(/\./g, ':');
                    document.getElementById('currentDateTime').innerHTML = `${date} ${time}`;
                }
                function setSukuBunga() {
                    $('#giro, #deposito').fadeOut(1000, function() {
                        $('#simpedes, #britama').fadeIn(1000);
                    });
                    setTimeout(() => {
                        $('#simpedes, #britama').fadeOut(1000, function() {
                            $('#giro, #deposito').fadeIn(1000);
                        });
                    }, 5000);
                }
                setInterval(setSukuBunga,10000)
                setInterval(updateTime, 1000);
                updateTime();
                const eventSource = new EventSource("http://127.0.0.1:8000/sse-antrian/{{ $cabang_id }}");
                eventSource.onmessage = function(event) {
                    const data = JSON.parse(event.data);
                    $('#antrianContainer').empty();
                    data.cs.map((item, index) => {
                        createAntrian(item, 'B')
                        console.log(item.is_recall)

                        if (item.is_recall == true) {
                            calling('B. ' + item.nomor, item.tujuan_name)
                            $.ajax({
                                type: "post",
                                url: "{{ route('recall-antrian') }}",
                                data: {
                                    id: item.id,
                                    is_recall: false,
                                    _token: "{{ csrf_token() }}"
                                },
                                success: function(response) {

                                }
                            });
                        }
                        if (!lastCs.includes(item.nomor)) {
                            let string = +item.nomor < 10 ? '0' + item.nomor : item.nomor
                            calling('B. ' + string, item.tujuan_name)
                            lastCs.push(item.nomor)
                        }

                    })
                    data.teller.map((item, index) => {
                        createAntrian(item, 'A')
                        if (item.is_recall == '1') {
                            calling('A. ' + item.nomor, item.tujuan_name)
                            $.ajax({
                                type: "post",
                                url: "{{ route('recall-antrian') }}",
                                data: {
                                    id: item.id,
                                    is_recall: 0,
                                    _token: "{{ csrf_token() }}"
                                },
                                success: function(response) {

                                }
                            });
                        }
                        if (!lastTeller.includes(item.nomor)) {
                            let string = item.nomor < 10 ? '0' + item.nomor : item.nomor
                            calling('A. ' + string, item.tujuan_name)
                            console.log(string);
                            lastTeller.push(item.nomor)
                        }
                    })
                }

                function createAntrian(item, jenis) {
                    let element = `
                    <div class="mt-4 d-flex">
                        <div class="bg-primary btn text-light " style="font-size: 24px;height:fit-content">
                            ${jenis}${item.nomor < 10 ? '0' + item.nomor : item.nomor}
                        </div>
                        <h1 class="ms-4 mt-auto" style="font-size: 24px;">
                            ${item.tujuan_name}
                        </h1>
                    </div>`
                    $('#antrianContainer').append(element);
                }

                function autoScroll() {
                    const container = document.getElementById('table-container');
                    container.scrollTop += 2;
                    if (container.scrollTop + container.clientHeight >= container.scrollHeight) {
                        container.scrollTop = 0;
                    }
                }

                function calling(nomor, tujuan) {
                    try {

                        const msg = new SpeechSynthesisUtterance(`Nomor. Antrian. ${nomor}. ke. ${tujuan}`);
                        msg.lang = 'id-ID';
                        msg.pitch = 1;
                        msg.rate = 0.9;
                        window.speechSynthesis.speak(msg);
                    } catch (error) {
                        console.log(error);

                    }

                }

                setInterval(autoScroll, 50); // Adjust the interval as needed
            </script>
        @endpush
    @else
        <div class="antrian-wrapper justify-content-center  d-flex align-items-center">
            <div class="">
                <h1 class="mb-5">Silahkan memilih cabang</h1>
                <div class="d-flex justify-content-center gap-5 ">
                    @foreach ($cabang as $item)
                        <a href="/?cabang_id={{ $item->id }}"
                            class="btn btn-lg btn-primary ">{{ $item->nama_cabang }}</a>
                    @endforeach

                </div>
            </div>
        </div>
    @endif
@endsection
