<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class DoctorController extends Controller
{
    public function dashboard()
    {
        // Only fetch pending appointments for the table
        $appointments = Appointment::where('status', 'pending')
            ->orderBy('preferredDate')
            ->get();

        // Counts for summary cards (all appointments)
        $pendingCount = Appointment::where('status', 'pending')->count();
        $approvedCount = Appointment::where('status', 'approved')->count();
        $rejectedCount = Appointment::where('status', 'rejected')->count();

        return view('doctor.dashboard', compact('appointments', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved'
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return back()->with('success', 'Appointment approved successfully');
    }

    public function deleteAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return back()->with('success', 'Appointment deleted successfully');
    }
}
