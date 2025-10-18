@extends('layouts.app')

@section('title', 'My Appointments')

@push('style')
    <style>
        .table-modern {
            border-collapse: separate;
            border-spacing: 0 8px;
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .table-modern tbody tr:hover {
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .table-modern tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-top: none;
            border-bottom: none;
        }

        .badge {
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 6px;
        }

        .btn-sm {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .card-table {
            background: #f9fafc;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
    </style>
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>List Appointments</h1>
            </div>

            <div class="section-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($appointments->isEmpty())
                    <div class="alert alert-info">
                        Belum ada appointment yang dibuat.
                    </div>
                @else
                    <div class="card-table">
                        <div class="flex-wrap mb-3 d-flex align-items-center">
                            <strong class="mr-2">Filter:</strong>
                            <a href="{{ route('appointment.index') }}"
                                class="btn btn-sm {{ request('status') == null ? 'btn-primary' : 'btn-outline-primary' }}">
                                Semua
                            </a>
                            <a href="{{ route('appointment.index', ['status' => 'pending']) }}"
                                class="btn btn-sm mx-2 {{ request('status') == 'pending' ? 'btn-primary' : 'btn-outline-warning' }}">
                                Pending
                            </a>
                            <a href="{{ route('appointment.index', ['status' => 'on_going']) }}"
                                class="btn btn-sm {{ request('status') == 'on_going' ? 'btn-primary' : 'btn-outline-success' }}">
                                On Going
                            </a>
                            <a href="{{ route('appointment.index', ['status' => 'done']) }}"
                                class="btn btn-sm ml-2 {{ request('status') == 'done' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                Done
                            </a>
                        </div>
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
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $sortedAppointments = $appointments->sortBy(function ($a) {
                                            return match ($a->status) {
                                                'pending' => 1,
                                                'on_going' => 2,
                                                'done' => 3,
                                                default => 4,
                                            };
                                        });
                                    @endphp

                                    @foreach ($sortedAppointments as $index => $appointment)
                                        <tr>
                                            <td>{{ $appointments->firstItem() + $index }}</td>
                                            <td><strong>{{ $appointment->name }}</strong></td>
                                            <td>{{ $appointment->phone }}</td>
                                            <td>{{ \Carbon\Carbon::parse($appointment->date)->translatedFormat('d M Y') }}
                                            </td>
                                            <td>{{ $appointment->start_time }} - {{ $appointment->end_time }}</td>
                                            <td>
                                                @php
                                                    switch ($appointment->status) {
                                                        case 'on_going':
                                                            $badgeClass = 'badge-success';
                                                            $status = 'Sedang Berjalan';
                                                            break;
                                                        case 'done':
                                                            $badgeClass = 'badge-secondary';
                                                            $status = 'Selesai';
                                                            break;
                                                        default:
                                                            $badgeClass = 'badge-warning';
                                                            $status = 'Pending';
                                                            break;
                                                    }
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="gap-1 d-inline-flex">
                                                    <form
                                                        action="{{ route('appointment.updateStatus', $appointment->id) }}"
                                                        method="POST" class="mr-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-outline-primary">
                                                            @if ($appointment->status === 'pending')
                                                                <i class="fas fa-play"></i> Mulai
                                                            @elseif($appointment->status === 'on_going')
                                                                <i class="fas fa-check"></i> Selesai
                                                            @else
                                                                <i class="fas fa-check-double"></i> Done
                                                            @endif
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('appointment.destroy', $appointment->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin mau batalkan appointment ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-times"></i> Cancel
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="mt-3">
                                {{ $appointments->links('pagination::bootstrap-4') }}
                            </div>

                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
