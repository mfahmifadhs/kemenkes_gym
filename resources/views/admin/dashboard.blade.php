@extends('admin.layout.app')

@section('content')

<div class="content-wrapper bg-light">

    {{-- HEADER --}}
    <div class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="font-weight-bold mb-1">
                        Dashboard
                    </h4>
                    <p class="text-muted mb-0">
                        Selamat datang kembali, {{ Auth::user()->nama }}!
                        Berikut ringkasan aktivitas member.
                    </p>
                </div>

                <div class="text-muted small mt-2 mt-md-0">
                    <i class="far fa-calendar-alt mr-1"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            {{-- STATISTIK MEMBER --}}
            @if (Auth::user()->uker_id != '121103')
            <div class="row">

                <div class="col-lg-4 col-md-6">
                    <div class="info-box shadow-sm border-0">
                        <span class="info-box-icon bg-primary elevation-0 rounded">
                            <i class="fas fa-users"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">Total Member</span>
                            <span class="info-box-number h4 mb-0">
                                {{ $totalMember->count() }}
                            </span>
                            <small class="text-muted">Seluruh anggota terdaftar</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="info-box shadow-sm border-0">
                        <span class="info-box-icon bg-success elevation-0 rounded">
                            <i class="fas fa-user-check"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">Member Aktif</span>
                            <span class="info-box-number h4 mb-0 text-success">
                                {{ $totalMember->where('status', 'true')->count() }}
                            </span>
                            <small class="text-muted">Anggota dengan status aktif</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="info-box shadow-sm border-0">
                        <span class="info-box-icon bg-danger elevation-0 rounded">
                            <i class="fas fa-user-times"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">Member Tidak Aktif</span>
                            <span class="info-box-number h4 mb-0 text-danger">
                                {{ $totalMember->where('status', 'false')->count() }}
                            </span>
                            <small class="text-muted">Anggota dengan status tidak aktif</small>
                        </div>
                    </div>
                </div>

            </div>
            @endif

            <div class="row">

                {{-- CHART --}}
                <div class="col-lg-4 col-md-12">

                    @if (!$bkpk)
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-0 pt-3">
                            <h6 class="font-weight-bold mb-0">
                                <i class="fas fa-chart-pie text-primary mr-2"></i>
                                Distribusi Peminatan
                            </h6>
                            <small class="text-muted">
                                Persentase peserta berdasarkan kelas
                            </small>
                        </div>

                        <div class="card-body">
                            <div style="height: 300px; position: relative;">
                                <canvas id="memberChart"></canvas>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0 text-center">
                            <span class="text-muted small">
                                Total peminatan:
                                <strong class="text-dark">
                                    {{ number_format($totalPeminatan) }}
                                </strong>
                            </span>
                        </div>
                    </div>
                    @else
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center p-3">
                            <img src="{{ asset('dist/img/bkpk-logo.png') }}"
                                class="img-fluid rounded"
                                alt="BKPK">
                        </div>
                    </div>
                    @endif

                </div>

                {{-- TABEL UNIT UTAMA --}}
                <div class="col-lg-8 col-md-12">

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-0 pt-3">
                            <h6 class="font-weight-bold mb-1">
                                <i class="fas fa-building text-primary mr-2"></i>
                                Peminatan Berdasarkan Unit Utama
                            </h6>
                            <small class="text-muted">
                                Jumlah anggota berdasarkan unit kerja
                            </small>
                        </div>

                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table id="table-sort-1"
                                    class="table table-hover text-sm mb-0">

                                    <thead>
                                        <tr class="text-muted">
                                            <th width="60">No</th>
                                            <th>Unit Utama</th>
                                            <th class="text-center" width="120">Jumlah Member</th>
                                            <th class="text-center" width="70">Detail</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($totalUtama as $row)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="font-weight-bold">
                                                {{ $row->nama_unit_utama }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-primary px-3 py-2">
                                                    {{ $row->total_member }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('member.searchBy', ['var' => 'utama', 'id' => $row->id_unit_utama]) }}"
                                                    class="btn btn-sm btn-outline-primary"
                                                    title="Lihat Member">
                                                    <i class="fas fa-arrow-right"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                Belum ada data peminatan.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            {{-- TABEL KELAS --}}
            @if (!$bkpk)
            <div class="row">

                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-0 pt-3">
                            <h6 class="font-weight-bold mb-1">
                                <i class="fas fa-dumbbell text-primary mr-2"></i>
                                Peminatan Berdasarkan Kelas
                            </h6>
                            <small class="text-muted">
                                Jumlah peserta pada setiap kelas
                            </small>
                        </div>

                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table id="table-sort-2"
                                    class="table table-hover text-sm mb-0">
                                    <thead>
                                        <tr class="text-muted">
                                            <th width="50">No</th>
                                            <th>Nama Kelas</th>
                                            <th class="text-center">Jumlah</th>
                                            <th class="text-center">Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($totalKelas as $row)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="font-weight-bold">
                                                {{ $row->nama_kelas }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-info px-3 py-2">
                                                    {{ $row->total_member }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('kelas.detail', $row->id_kelas) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                Belum ada data kelas.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STATUS KEPEGAWAIAN --}}
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-0 pt-3">
                            <h6 class="font-weight-bold mb-1">
                                <i class="fas fa-id-card text-primary mr-2"></i>
                                Status Kepegawaian
                            </h6>
                            <small class="text-muted">
                                Distribusi peserta berdasarkan status kepegawaian
                            </small>
                        </div>

                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table id="table-sort-3"
                                    class="table table-hover text-sm mb-0">
                                    <thead>
                                        <tr class="text-muted">
                                            <th>Instansi</th>
                                            <th class="text-center">Total</th>
                                            <th class="text-center">PNS</th>
                                            <th class="text-center">PPNPN</th>
                                            <th class="text-center">Lainnya</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($totalStatus as $row)
                                        <tr>
                                            <td class="font-weight-bold">
                                                {{ strtoupper($row->instansi) }}
                                            </td>
                                            <td class="text-center">
                                                {{ $row->total_member }}
                                            </td>
                                            <td class="text-center">
                                                {{ $row->instansi == 'pusat' ? $row->total_pns : '-' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $row->instansi == 'pusat' ? $row->total_ppnpn : '-' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $row->instansi == 'pusat' ? $row->total_member - $row->total_pns - $row->total_ppnpn : '-' }}
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">
                                                Belum ada data status kepegawaian.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            @endif

        </div>
    </div>
</div>

@section('js')
<script>
    var surveyUrl = "{{ route('member.chart') }}";
    var Survey = [];
    var SurveyTotal = [];

    $(document).ready(function() {

        $.get(surveyUrl, function(result) {

            result.forEach(function(data) {
                Survey.push(data.nama_kelas);
                SurveyTotal.push(data.total_member);
            });

            var chartCanvas = document.getElementById('memberChart');

            if (!chartCanvas) return;

            new Chart(chartCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: Survey,
                    datasets: [{
                        data: SurveyTotal,
                        backgroundColor: [
                            '#007bff',
                            '#28a745',
                            '#ffc107',
                            '#dc3545',
                            '#17a2b8',
                            '#6610f2',
                            '#fd7e14',
                            '#20c997',
                            '#6f42c1',
                            '#e83e8c',
                            '#6c757d'
                        ],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutoutPercentage: 65,
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 15,
                            fontSize: 11,
                            usePointStyle: true,

                            generateLabels: function(chart) {
                                var data = chart.data;
                                var dataset = data.datasets[0];

                                var total = dataset.data.reduce(function(a, b) {
                                    return a + Number(b);
                                }, 0);

                                return data.labels.map(function(label, i) {
                                    var value = Number(dataset.data[i]);

                                    var percentage = total > 0 ?
                                        ((value / total) * 100).toFixed(1) :
                                        0;

                                    return {
                                        text: label + ' (' + percentage + '%)',
                                        fillStyle: dataset.backgroundColor[i] || '#ccc',
                                        strokeStyle: dataset.backgroundColor[i] || '#ccc',
                                        lineWidth: 0,
                                        hidden: isNaN(value) || value === 0,
                                        index: i
                                    };
                                });
                            }
                        }
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, data) {
                                var label = data.labels[tooltipItem.index] || '';
                                var value = data.datasets[0].data[tooltipItem.index];

                                return label + ': ' + value + ' peserta';
                            }
                        }
                    }
                }
            });
        });

    });
</script>
@endsection

@endsection
