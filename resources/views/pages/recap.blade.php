@extends('layouts.app')

@section('title', 'Recap Appointments')

@push('style')
    <style>
        /* === SUMMARY CARD STYLE === */
        .recap-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .recap-card {
            background: linear-gradient(145deg, #ffffff, #f3f4f7);
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: 0.2s ease;
        }

        .recap-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
        }

        .recap-card h4 {
            margin: 0;
            font-size: 15px;
            color: #555;
            font-weight: 600;
            text-transform: uppercase;
        }

        .recap-card .count {
            font-size: 26px;
            font-weight: 700;
            margin-top: 10px;
        }

        /* === FILTER BAR STYLE === */
        .filter-bar {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            padding: 16px 20px;
            margin-bottom: 30px;
        }

        /* === TABLE STYLE === */
        .table-modern {
            border-collapse: separate;
            border-spacing: 0 10px;
            width: 100%;
        }

        .table-modern thead th {
            background: #f1f3f9;
            color: #555;
            font-weight: 600;
            border: none;
            padding: 14px;
            text-transform: uppercase;
            font-size: 13px;
        }

        .table-modern tbody tr {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .table-modern tbody tr:hover {
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .table-modern tbody td {
            padding: 14px 16px;
            vertical-align: middle;
        }

        .card-table {
            background: #f9fafc;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-top: 30px;
        }

        .chart-container {
            background: #fff;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-top: 30px;
        }

        .chart-container h4 {
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
        }
    </style>
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Recap Appointments</h1>
            </div>

            <div class="section-body">
                {{-- Filter Form --}}
                <form method="GET" action="{{ route('appointment.recap') }}"
                    class="flex-wrap gap-3 filter-bar d-flex align-items-end">
                    <div class="mb-2 mr-3 form-group">
                        <label>Bulan</label>
                        <select name="month" class="form-control">
                            @foreach ($months as $key => $m)
                                <option value="{{ $key }}" {{ $month == $key ? 'selected' : '' }}>
                                    {{ $m }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2 mr-3 form-group">
                        <label>Tahun</label>
                        <select name="year" class="form-control">
                            @foreach ($years as $y)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Tampilkan
                        </button>
                    </div>
                </form>

                {{-- Summary Cards --}}
                <div class="recap-summary">
                    <div class="recap-card">
                        <h4>Pending</h4>
                        <div class="count text-warning">{{ $countPending }}</div>
                    </div>
                    <div class="recap-card">
                        <h4>On Going</h4>
                        <div class="count text-success">{{ $countOnGoing }}</div>
                    </div>
                    <div class="recap-card">
                        <h4>Done</h4>
                        <div class="count text-secondary">{{ $countDone }}</div>
                    </div>
                    <div class="recap-card">
                        <h4>Total</h4>
                        <div class="count text-primary">{{ $appointments->count() }}</div>
                    </div>
                </div>
                
                {{-- rekap pemasukan --}}
                <div class="recap-card">
                    <h4>Total Pemasukan</h4>
                    <div class="count text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
                </div>
                {{-- CHART --}}
                <div class="chart-container">
                    <h4> Grafik Jumlah Appointment per Bulan</h4>
                    <canvas id="appointmentChart" height="100"></canvas>
                </div>

                {{-- Tabel Detail --}}
                @if ($appointments->isEmpty())
                    <div class="mt-4 text-center alert alert-info">
                        <i class="fas fa-info-circle"></i> Tidak ada appointment untuk periode ini.
                    </div>
                @else
                    <div class="mt-4 card-table">
                        <div class="table-responsive">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama</th>
                                        <th>No. Telepon</th>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($appointments as $index => $appointment)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><strong>{{ $appointment->name }}</strong></td>
                                            <td>{{ $appointment->phone }}</td>
                                            <td>{{ \Carbon\Carbon::parse($appointment->date)->translatedFormat('d M Y') }}
                                            </td>
                                            <td>{{ $appointment->start_time }} - {{ $appointment->end_time }}</td>
                                            <td>
                                                @php
                                                    $statusClass = match ($appointment->status) {
                                                        'pending' => 'badge-warning',
                                                        'on_going' => 'badge-success',
                                                        'done' => 'badge-secondary',
                                                        default => 'badge-light',
                                                    };
                                                @endphp
                                                <span class="badge {{ $statusClass }}">
                                                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('appointmentChart').getContext('2d');

        const chartData = @json($chartData);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Jumlah Appointment',
                    data: chartData.values,
                    backgroundColor: '#4e73df',
                    borderRadius: 6,
                    barThickness: 35
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#333',
                        bodyColor: '#555',
                        borderColor: '#ddd',
                        borderWidth: 1
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush
