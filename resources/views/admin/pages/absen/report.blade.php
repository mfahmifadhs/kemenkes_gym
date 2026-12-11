@extends('admin.layout.app')

@section('content')

<div class="content-wrapper bg-light">

    {{-- HEADER --}}
    <div class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="font-weight-bold mb-1">Laporan Kehadiran</h4>
                    <p class="text-muted mb-0">
                        Ringkasan aktivitas dan statistik kehadiran member Gym.
                    </p>
                </div>

                <div class="text-muted small mt-2">
                    <i class="far fa-calendar-alt mr-1"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            @php
            $bulanAktif = request('bulan', now()->month);
            $tahunAktif = request('tahun', now()->year);
            @endphp

            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ url()->current() }}">
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label>Bulan</label>
                                <select name="bulan" class="form-control">
                                    <option value="semua" {{ $bulanAktif == 'semua' ? 'selected' : '' }}>
                                        Semua Bulan
                                    </option>

                                    @foreach (range(1, 12) as $bulan)
                                    <option value="{{ $bulan }}"
                                        {{ $bulanAktif == $bulan ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Tahun</label>
                                <select name="tahun" class="form-control">
                                    @foreach (range(now()->year, now()->year - 5) as $tahun)
                                    <option value="{{ $tahun }}"
                                        {{ $tahunAktif == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-5">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Terapkan Filter
                                </button>

                                <a href="{{ url()->current() }}" class="btn btn-secondary">
                                    <i class="fas fa-sync-alt"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- GRAFIK DAN LAPORAN HARIAN --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-3">
                    <h6 class="font-weight-bold mb-1">
                        <i class="fas fa-chart-area text-primary mr-2"></i>
                        Tren Kehadiran
                    </h6>
                    <small class="text-muted">
                        Grafik jumlah kehadiran berdasarkan tanggal
                    </small>
                </div>

                <div class="card-body">
                    <div style="height: 320px; position: relative;">
                        <canvas id="memberChart"></canvas>
                    </div>
                </div>


                <div class="card-body border-top">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="font-weight-bold mb-1">Riwayat Kehadiran Bulanan</h6>
                            <small class="text-muted">Rekap jumlah kehadiran setiap bulan</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="table-report"
                            class="table table-hover text-sm mb-0">
                            <thead>
                                <tr class="text-muted">
                                    <th width="60">No</th>
                                    <th>Bulan</th>
                                    <th>Total Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody id="table-body">
                                <tr>
                                    <td colspan="3" class="text-muted">Memuat data...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            {{-- LAPORAN UNIT --}}
            <div class="row">

                {{-- UNIT UTAMA --}}
                <div class="col-lg-5 mb-5">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-0 pt-3">
                            <h6 class="font-weight-bold mb-1">
                                <i class="fas fa-building text-primary mr-2"></i>
                                Kehadiran Unit Utama
                            </h6>
                            <small class="text-muted">
                                Rekap berdasarkan unit utama
                            </small>
                        </div>

                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table id="table-sort-1"
                                    class="table table-hover text-sm mb-0">
                                    <thead>
                                        <tr class="text-muted">
                                            <th width="50">No</th>
                                            <th>Nama Unit Utama</th>
                                            <th class="text-center">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-unit-utama">
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">
                                                Memuat data...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- UNIT KERJA --}}
                <div class="col-lg-7 mb-5">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-0 pt-3">
                            <h6 class="font-weight-bold mb-1">
                                <i class="fas fa-sitemap text-primary mr-2"></i>
                                Kehadiran Unit Kerja
                            </h6>
                            <small class="text-muted">
                                Rekap berdasarkan unit kerja
                            </small>
                        </div>

                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table id="table-sort-2"
                                    class="table table-hover text-sm mb-0">
                                    <thead>
                                        <tr class="text-muted">
                                            <th width="50">No</th>
                                            <th>Nama Unit Kerja</th>
                                            <th class="text-center">Total Kehadiran</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-unit-kerja">
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">
                                                Memuat data...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

@section('js')


<script>
    $(document).ready(function() {

        var surveyUrl = "{{ route('absen.chart') }}";
        var filterBulan = "{{ $bulanAktif }}";
        var filterTahun = "{{ $tahunAktif }}";
        var chartCanvas = document.getElementById('memberChart');

        // ==========================================
        // 1. KONFIGURASI CHART.JS
        // ==========================================

        var memberChart = null;

        if (chartCanvas && typeof Chart !== 'undefined') {
            memberChart = new Chart(chartCanvas.getContext('2d'), {
                type: 'bar',

                data: {
                    labels: [],
                    datasets: [{
                        label: 'Total Kehadiran',
                        data: [],
                        backgroundColor: 'rgba(0, 123, 255, 0.75)',
                        hoverBackgroundColor: '#0056b3',
                        borderColor: '#007bff',
                        borderWidth: 1,
                        borderRadius: 5,
                        maxBarThickness: 45
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 10,
                            padding: 20
                        }
                    },

                    tooltips: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(tooltipItem, data) {
                                var value = tooltipItem.yLabel;

                                return ' Total Kehadiran: ' +
                                    Number(value).toLocaleString('id-ID');
                            }
                        }
                    },

                    scales: {
                        xAxes: [{
                            gridLines: {
                                display: false
                            },
                            ticks: {
                                autoSkip: true,
                                maxRotation: 45,
                                minRotation: 0
                            }
                        }],

                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                precision: 0,
                                callback: function(value) {
                                    return Number(value).toLocaleString('id-ID');
                                }
                            },
                            gridLines: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            scaleLabel: {
                                display: true,
                                labelString: 'Jumlah Kehadiran'
                            }
                        }]
                    }
                }
            });
        }


        // ==========================================
        // 2. AMBIL DATA DARI CONTROLLER
        // ==========================================

        $.get(surveyUrl, {
            bulan: filterBulan,
            tahun: filterTahun
        }, function(response) {

            var chartData = response.chart || [];
            var detailData = response.detail || [];
            var utamaData = response.reportUtama || [];
            var ukerData = response.reportUker || [];


            // ==========================================
            // 3. UPDATE GRAFIK
            // ==========================================

            if (memberChart) {

                memberChart.data.labels = chartData.map(function(item) {
                    return item.label;
                });

                memberChart.data.datasets[0].data = chartData.map(function(item) {
                    return Number(item.total_absen);
                });

                memberChart.update();
            }


            // ==========================================
            // 4. TABEL RIWAYAT KEHADIRAN
            // ==========================================

            var tbody = $('#table-body');

            // Hancurkan DataTables sebelum mengubah isi tabel
            if ($.fn.DataTable &&
                $.fn.DataTable.isDataTable('#table-report')) {
                $('#table-report').DataTable().destroy();
            }

            tbody.empty();

            if (detailData.length === 0) {

                tbody.html(`
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Belum ada data kehadiran.
                        </td>
                    </tr>
                `);

            } else {

                detailData.slice().reverse().forEach(function(data, index) {

                    tbody.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td class="font-weight-bold">
                                ${data.nama_bulan} ${data.tahun}
                            </td>
                            <td class="font-weight-bold">
                                ${Number(data.total_absen).toLocaleString('id-ID')}
                            </td>
                        </tr>
                    `);

                });

            }


            // ==========================================
            // 5. TABEL UNIT UTAMA
            // ==========================================

            var tbodyUtama = $('#table-unit-utama');

            tbodyUtama.empty();

            if (utamaData.length === 0) {

                tbodyUtama.html(`
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Belum ada data Unit Utama.
                        </td>
                    </tr>
                `);

            } else {

                utamaData.forEach(function(data, index) {

                    tbodyUtama.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td class="font-weight-bold">
                                ${$('<div>').text(data.nama_unit_utama || '-').html()}
                            </td>
                            <td class="text-center">
                                <span class="badge badge-primary px-3 py-2">
                                    ${Number(data.total).toLocaleString('id-ID')}
                                </span>
                            </td>
                        </tr>
                    `);

                });

            }


            // ==========================================
            // 6. TABEL UNIT KERJA
            // ==========================================

            var tbodyUker = $('#table-unit-kerja');

            tbodyUker.empty();

            if (ukerData.length === 0) {

                tbodyUker.html(`
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Belum ada data Unit Kerja.
                        </td>
                    </tr>
                `);

            } else {

                ukerData.forEach(function(data, index) {

                    tbodyUker.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td class="font-weight-bold">
                                ${$('<div>').text(data.nama_unit_kerja || '-').html()}
                            </td>
                            <td class="text-center">
                                <span class="badge badge-success px-3 py-2">
                                    ${Number(data.total).toLocaleString('id-ID')}
                                </span>
                            </td>
                        </tr>
                    `);

                });

            }


            // ==========================================
            // 7. INISIALISASI DATATABLES
            // ==========================================

            if ($.fn.DataTable) {

                $('#table-report').DataTable({
                    responsive: true,
                    lengthChange: true,
                    autoWidth: false,
                    info: true,
                    paging: true,
                    searching: true,
                    ordering: false,
                    pageLength: 10,

                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Tidak ada data",
                        zeroRecords: "Data tidak ditemukan",
                        paginate: {
                            previous: "Sebelumnya",
                            next: "Selanjutnya"
                        }
                    },

                    dom: '<"row mb-3"<"col-md-6"B><"col-md-6"f>>rt<"row mt-3"<"col-md-6"l><"col-md-6"p>>',

                    buttons: [{
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf mr-1"></i> Export PDF',
                        pageSize: 'A4',
                        className: 'btn btn-danger btn-sm',
                        title: 'Laporan Kehadiran',

                        exportOptions: {
                            columns: [0, 1, 2]
                        }
                    }]
                });

            }

        }).fail(function(xhr) {

            console.error('Gagal memuat data absensi:', xhr.responseText);

            $('#table-body').html(`
                <tr>
                    <td colspan="3" class="text-center text-danger py-4">
                        Gagal memuat data kehadiran.
                    </td>
                </tr>
            `);

            $('#table-unit-utama, #table-unit-kerja').html(`
                <tr>
                    <td colspan="3" class="text-center text-danger py-4">
                        Gagal memuat data.
                    </td>
                </tr>
            `);

        });

    });
</script>


@endsection
