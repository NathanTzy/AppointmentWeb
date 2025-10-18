<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class AppointmentController extends Controller
{

    public function index(Request $request)
    {
        $status = $request->query('status');

        $appointments = Appointment::query()
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderByRaw("
                CASE 
                    WHEN status = 'pending' THEN 1
                    WHEN status = 'on_going' THEN 2
                    WHEN status = 'done' THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('date', 'asc')
            ->paginate(5)
            ->withQueryString();

        return view('pages.appointment.index', compact('appointments', 'status'));
    }

    public function create()
    {
        $slots = $this->generateSlots();
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('Y-m-d', strtotime("+$i days"));
        }

        // Ambil semua appointment 7 hari ke depan
        $appointments = \App\Models\Appointment::whereBetween('date', [$dates[0], end($dates)])
            ->get()
            ->groupBy('date');

        // Hitung tanggal yang full booked
        $booked = [];
        foreach ($appointments as $date => $records) {
            $booked[$date] = $records;
        }

        return view('pages.appointment.create', compact('slots', 'dates', 'booked'));
    }

    private function generateSlots()
    {
        $start = strtotime('09:00');
        $end = strtotime('17:00');
        $slots = [];

        while ($start < $end) {
            $slotStart = date('H:i', $start);
            $slotEnd = date('H:i', strtotime('+30 minutes', $start));

            if (strtotime($slotEnd) > $end) break;

            $slots[] = $slotStart . ' - ' . $slotEnd;
            $start = strtotime('+30 minutes', $start); // langsung lanjut tanpa jeda
        }

        return $slots;
    }


    // API buat ambil slot available per tanggal
    public function getAvailableSlots($date)
    {
        $allSlots = $this->generateSlots();
        $booked = Appointment::where('date', $date)->get();

        $available = [];

        foreach ($allSlots as $slot) {
            [$slotStartStr, $slotEndStr] = explode(' - ', $slot);
            $slotStart = strtotime($slotStartStr);
            $slotEnd = strtotime($slotEndStr);

            $isBooked = false;
            foreach ($booked as $b) {
                if (
                    ($slotStart >= strtotime($b->start_time) && $slotStart < strtotime($b->end_time)) ||
                    ($slotEnd > strtotime($b->start_time) && $slotEnd <= strtotime($b->end_time))
                ) {
                    $isBooked = true;
                    break;
                }
            }

            if (!$isBooked) $available[] = $slot;
        }

        return response()->json($available);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|string',
            'status' => 'pending',
        ]);

        [$start, $end] = explode(' - ', $request->time);

        // cek slot sudah ada
        $exists = Appointment::where('date', $request->date)
            ->where('start_time', $start)
            ->exists();

        if ($exists) {
            return back()->withErrors(['time' => 'Slot already booked!'])->withInput();
        }

        Appointment::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'date' => $request->date,
            'start_time' => $start,
            'end_time' => $end,
        ]);

        return redirect()->route('appointment.my')->with('success', 'Appointment booked!');
    }

    public function show(Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        return view('pages.appointment.show', compact('appointment'));
    }

    public function edit($id)
    {
        $appointment = Appointment::findOrFail($id);

        // Cegah edit kalau status bukan pending
        if ($appointment->status !== 'pending') {
            return redirect()->route('appointment.index')
                ->with('error', 'Appointment hanya bisa diedit saat status pending.');
        }

        // Generate slot waktu 09:00–17:00 tiap 30 menit
        $slots = $this->generateSlots();

        // Generate tanggal 7 hari ke depan
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('Y-m-d', strtotime("+$i days"));
        }

        // Ambil semua appointment 7 hari ke depan
        $appointments = Appointment::whereBetween('date', [$dates[0], end($dates)])
            ->get()
            ->groupBy('date');

        // Ambil slot yang sudah dibooking per tanggal
        $booked = [];
        foreach ($appointments as $date => $records) {
            $booked[$date] = $records->pluck('start_time')->toArray();
        }

        return view('pages.appointment.edit', compact('appointment', 'slots', 'dates', 'booked'));
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->status !== 'pending') {
            return redirect()->route('appointment.index')
                ->with('error', 'Appointment hanya bisa diedit saat status pending.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'date' => 'required|date',
            'time' => 'required|string',
        ]);

        [$start, $end] = explode(' - ', $request->time);

        $appointment->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'date' => $request->date,
            'start_time' => $start,
            'end_time' => $end,
        ]);

        return redirect()->route('appointment.my')
            ->with('success', 'Appointment berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // Cari appointment sesuai ID dan user yang sedang login
        $appointment = Appointment::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Hapus appointment
        $appointment->delete();

        // Redirect balik ke halaman my appointments dengan pesan sukses
        return redirect()->route('appointment.create')
            ->with('success', 'Appointment berhasil dibatalkan.');
    }

    public function myAppointments()
    {
        $appointments = Appointment::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->orderBy('start_time')
            ->get();

        return view('pages.appointment.my', compact('appointments'));
    }

    public function updateStatus($id)
    {
        $appointment = Appointment::findOrFail($id);

        switch ($appointment->status) {
            case 'pending':
                $appointment->status = 'on_going';
                break;
            case 'on_going':
                $appointment->status = 'done';
                break;
            case 'done':
                return redirect()->back()->with('success', 'Appointment sudah selesai.');
        }

        $appointment->save();

        return redirect()->back()->with('success', 'Status appointment berhasil diperbarui!');
    }

    public function recap(Request $request)
    {
        $month = $request->query('month', now()->format('m'));
        $year = $request->query('year', now()->format('Y'));

        // ambil data appointment sesuai bulan & tahun
        $appointments = Appointment::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'asc')
            ->get();

        // hitung jumlah per status
        $countPending = $appointments->where('status', 'pending')->count();
        $countOnGoing = $appointments->where('status', 'on_going')->count();
        $countDone = $appointments->where('status', 'done')->count();

        // buat daftar bulan dan tahun untuk dropdown filter
        $months = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];
        $years = range(date('Y') - 5, date('Y') + 2); // 5 tahun ke belakang dan 2 ke depan


        $chartData = [
            'labels' => [],
            'values' => []
        ];

        $monthlyStats = \App\Models\Appointment::selectRaw('MONTH(date) as month, COUNT(*) as total')
            ->whereYear('date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        foreach ($monthlyStats as $stat) {
            $chartData['labels'][] = \Carbon\Carbon::create()->month($stat->month)->translatedFormat('F');
            $chartData['values'][] = $stat->total;
        }

        $totalAppointments = $appointments->count();
        $totalIncome = $totalAppointments * 30000;

        return view('pages.recap', compact(
            'appointments',
            'months',
            'month',
            'years',
            'year',
            'countPending',
            'countOnGoing',
            'countDone',
            'chartData',
            'totalIncome'
        ));
    }
}
