@extends('layouts.app')

@section('title', 'My Appointments')

@push('style')
    <style>
        .appointment-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            background: #fff;
            overflow: hidden;
        }

        .appointment-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }

        .appointment-card .card-header {
            background: linear-gradient(135deg, #6777ef, #5865f2);
            color: white;
            padding: 14px 18px;
        }

        .appointment-card .card-body {
            padding: 20px;
        }

        .appointment-card .card-title {
            font-weight: 600;
            font-size: 1.1rem;
            color: #34395e;
            margin-bottom: 8px;
        }

        .appointment-card p {
            color: #60697b;
            line-height: 1.5;
        }

        .appointment-card .btn {
            font-weight: 500;
            border-radius: 8px;
            padding: 6px 14px;
            transition: all 0.2s;
        }

        .appointment-card .btn-outline-primary {
            border-color: #6777ef;
            color: #6777ef;
        }

        .appointment-card .btn-outline-primary:hover {
            background: #6777ef;
            color: white;
        }

        .appointment-card .btn-outline-danger {
            border-color: #fc544b;
            color: #fc544b;
        }

        .appointment-card .btn-outline-danger:hover {
            background: #fc544b;
            color: white;
        }

        .appointment-card .btn-outline-warning {
            border-color: #ffc107;
            color: #ffc107;
        }

        .appointment-card .btn-outline-warning:hover {
            background: #ffc107;
            color: white;
        }

        .badge-status {
            font-size: 0.8rem;
            padding: 4px 8px;
            border-radius: 8px;
            font-weight: 500;
        }

        .badge-pending {
            background-color: #ffeeba;
            color: #856404;
        }

        .badge-on_going {
            background-color: #c3e6cb;
            color: #155724;
        }

        .badge-done {
            background-color: #f5c6cb;
            color: #721c24;
        }

        .no-appointment {
            text-align: center;
            padding: 50px 20px;
            color: #777;
        }
    </style>
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>My Appointments</h1>
            </div>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal!</strong> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="section-body">
                @if ($appointments->isEmpty())
                    <div class="no-appointment">
                        <i class="mb-3 fas fa-calendar-times fa-3x text-secondary"></i>
                        <p>Belum ada appointment yang dibuat.</p>
                        <a href="{{ route('appointment.create') }}" class="btn btn-primary">
                            <i class="mr-1 fas fa-plus"></i> Buat Appointment Baru
                        </a>
                    </div>
                @else
                    <div class="row">
                        @foreach ($appointments as $appointment)
                            @php
                                switch ($appointment->status) {
                                    case 'on_going':
                                        $badgeClass = 'badge-on_going';
                                        $statusLabel = 'Sedang Berjalan';
                                        break;
                                    case 'done':
                                        $badgeClass = 'badge-done';
                                        $statusLabel = 'Selesai';
                                        break;
                                    default:
                                        $badgeClass = 'badge-pending';
                                        $statusLabel = 'Pending';
                                        break;
                                }
                            @endphp

                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="appointment-card card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <span>
                                            <i class="mr-2 fas fa-calendar-day"></i>
                                            {{ \Carbon\Carbon::parse($appointment->date)->format('D, d M Y') }}
                                        </span>
                                        <span class="badge badge-light">
                                            {{ $appointment->start_time }} - {{ $appointment->end_time }}
                                        </span>
                                    </div>

                                    <div class="card-body">
                                        <h5 class="card-title">Appointment Terapi</h5>
                                        <p class="mb-1 card-text">
                                            {{ $appointment->name }}
                                        </p>
                                        <span class="badge-status {{ $badgeClass }} mt">
                                            <i class="mt-3 mr-1 fas fa-info-circle"></i> {{ $statusLabel }}
                                        </span>
                                    </div>

                                    <div class="card-footer d-flex justify-content-between align-items-center">
                                        <a href="{{ route('appointment.show', $appointment->id) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            <i class="mr-1 fas fa-eye"></i> View
                                        </a>

                                        @if ($appointment->status === 'pending')
                                            <a href="{{ route('appointment.edit', $appointment->id) }}"
                                                class="btn btn-outline-warning btn-sm">
                                                <i class="mr-1 fas fa-edit"></i> Edit
                                            </a>

                                            <form action="{{ route('appointment.destroy', $appointment->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin mau cancel appointment ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="mr-1 fas fa-times"></i> Cancel
                                                </button>
                                            </form>
                                        @elseif ($appointment->status === 'on_going')
                                            <span class="text-muted small">
                                                <i class="mr-1 fas fa-clock"></i> Tidak bisa membatalkan
                                            </span>
                                        @elseif ($appointment->status === 'done')
                                            <span class="text-muted small">
                                                <i class="mr-1 fas fa-check-circle"></i> Selesai
                                            </span>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
