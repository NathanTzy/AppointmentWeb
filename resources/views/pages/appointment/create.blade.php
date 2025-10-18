@extends('layouts.app')

@section('title', 'Buat Appointment')

@push('style')
    <style>
        /* === Slot Styling (rapi & responsive) === */
        .slot-wrapper {
            display: flex;
            align-items: center;
            margin-top: 8px;
        }

        .slot-container-wrapper {
            overflow-x: auto;
            flex: 1;
            scroll-behavior: smooth;
        }

        .slot-container {
            display: flex;
            gap: 14px;
            padding: 8px 0;
        }

        .slot-card {
            flex: 0 0 auto;
            min-width: 130px;
            padding: 12px 16px;
            border: 2px solid #e4e6ef;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            background: #fff;
            transition: all 0.25s ease;
            font-weight: 500;
            user-select: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .slot-card:hover {
            border-color: #6777ef;
            background: #f0f3ff;
            color: #6777ef;
        }

        .slot-card.active {
            border-color: #6777ef;
            background: #6777ef;
            color: #fff;
            font-weight: 600;
        }

        .slot-card.disabled {
            background-color: #f8f9fa;
            color: #aaa;
            border-color: #ddd;
            cursor: not-allowed;
            opacity: 0.6;
            pointer-events: none;
        }

        .slot-nav {
            border-radius: 50%;
            width: 38px;
            height: 38px;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f3f5;
            border: none;
            transition: all 0.2s ease;
        }

        .slot-nav:hover {
            background: #e2e5ea;
        }
    </style>
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Buat Appointment</h1>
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
                <div class="row justify-content-center">
                    <div class="col-12 col-md-8 col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('appointment.store') }}" method="POST">
                                    @csrf

                                    {{-- NAMA --}}
                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input name="name" class="form-control" required>
                                    </div>

                                    {{-- PHONE --}}
                                    <div class="form-group">
                                        <label>No. Telepon</label>
                                        <input name="phone" class="form-control" required>
                                    </div>

                                    {{-- PILIH TANGGAL --}}
                                    <div class="form-group">
                                        <label>Tanggal</label>
                                        <div class="slot-wrapper">
                                            <button type="button" class="mr-2 slot-nav prev">
                                                <i class="fas fa-chevron-left"></i>
                                            </button>

                                            <div class="slot-container-wrapper">
                                                <div class="slot-container">
                                                    @foreach ($dates as $date)
                                                        @php
                                                            $bookedCount = isset($booked[$date])
                                                                ? count($booked[$date])
                                                                : 0;
                                                            $totalSlots = count($slots);
                                                            $isFullyBooked = $bookedCount >= $totalSlots;
                                                        @endphp
                                                        <div class="slot-card date-card {{ $isFullyBooked ? 'disabled' : '' }}"
                                                            data-date="{{ $date }}">
                                                            <i class="mr-1 fas fa-calendar-day"></i>
                                                            {{ \Carbon\Carbon::parse($date)->format('D, d M') }}
                                                            @if ($isFullyBooked)
                                                                <br><small class="text-danger">Fully Booked</small>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <button type="button" class="ml-2 slot-nav next">
                                                <i class="fas fa-chevron-right"></i>
                                            </button>
                                        </div>
                                        <input type="hidden" name="date" id="date">
                                    </div>

                                    {{-- PILIH WAKTU --}}
                                    <div class="form-group">
                                        <label>Slot Waktu</label>
                                        <div class="slot-wrapper">
                                            <button type="button" class="mr-2 slot-nav prev">
                                                <i class="fas fa-chevron-left"></i>
                                            </button>

                                            <div class="slot-container-wrapper">
                                                <div class="slot-container" id="time-slots">
                                                    <small class="text-muted">Pilih tanggal terlebih dahulu</small>
                                                </div>
                                            </div>

                                            <button type="button" class="ml-2 slot-nav next">
                                                <i class="fas fa-chevron-right"></i>
                                            </button>
                                        </div>
                                        <input type="hidden" name="time" id="time">
                                    </div>

                                    <div class="text-right">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="mr-1 fas fa-calendar-check"></i> Book Appointment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const timeSlotsContainer = document.getElementById('time-slots');

            // klik tanggal
            document.querySelectorAll('.date-card').forEach(card => {
                card.addEventListener('click', async function() {
                    if (this.classList.contains('disabled')) return;

                    document.querySelectorAll('.date-card').forEach(c => c.classList.remove(
                        'active'));
                    this.classList.add('active');
                    document.getElementById('date').value = this.dataset.date;

                    const date = this.dataset.date;
                    const res = await fetch(`/appointment/available-slots/${date}`);
                    const slots = await res.json();

                    timeSlotsContainer.innerHTML = '';

                    if (slots.length === 0) {
                        timeSlotsContainer.innerHTML =
                            '<small class="text-danger">Tidak ada slot tersedia</small>';
                        return;
                    }

                    slots.forEach(slot => {
                        const div = document.createElement('div');
                        div.className = 'slot-card';
                        div.innerHTML = `<i class="mr-1 fas fa-clock"></i>${slot}`;
                        div.dataset.value = slot;

                        div.addEventListener('click', function() {
                            document.querySelectorAll('#time-slots .slot-card')
                                .forEach(c => c.classList.remove('active'));
                            this.classList.add('active');
                            document.getElementById('time').value = this.dataset
                                .value;
                        });

                        timeSlotsContainer.appendChild(div);
                    });
                });
            });

            // tombol slider kiri-kanan
            document.querySelectorAll('.slot-wrapper').forEach(wrapper => {
                const wrapperContainer = wrapper.querySelector('.slot-container-wrapper');
                const prev = wrapper.querySelector('.slot-nav.prev');
                const next = wrapper.querySelector('.slot-nav.next');

                if (!prev || !next) return;

                prev.addEventListener('click', () => wrapperContainer.scrollBy({
                    left: -200,
                    behavior: 'smooth'
                }));
                next.addEventListener('click', () => wrapperContainer.scrollBy({
                    left: 200,
                    behavior: 'smooth'
                }));
            });
        });
    </script>
@endpush
