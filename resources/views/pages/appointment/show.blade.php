@extends('layouts.app')

@section('title', 'Detail Appointment')

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Detail Appointment</h1>
            </div>

            <div class="section-body">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6">
                        {{-- Card --}}
                        <div class="border-0 shadow-sm card">
                            <div class="text-white card-header bg-primary">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h4 class="mb-1">
                                            <i class="mr-2 fas fa-calendar-check"></i>
                                            {{ \Carbon\Carbon::parse($appointment->date)->translatedFormat('l, d F Y') }}
                                        </h4>
                                        {{-- Tulisan Appointment Card lebih besar --}}
                                        <span class="mt-1 d-block h5 font-weight-bold">APPOINTMENT CARD</span>
                                    </div>

                                    
                                </div>
                            </div>

                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong>Nama</strong>
                                        <span>{{ $appointment->name }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong>Nomor Telepon</strong>
                                        <span>{{ $appointment->phone }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong>Tanggal</strong>
                                        <span>{{ \Carbon\Carbon::parse($appointment->date)->translatedFormat('d M Y') }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong>Waktu</strong>
                                        <span>{{ $appointment->start_time }} - {{ $appointment->end_time }}</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="card-footer bg-light d-flex justify-content-between">
                                <a href="{{ route('appointment.my') }}" class="btn btn-outline-primary">
                                    <i class="mr-1 fas fa-arrow-left"></i> Kembali
                                </a>
                               
                            </div>
                        </div>
                        {{-- /Card --}}


                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
