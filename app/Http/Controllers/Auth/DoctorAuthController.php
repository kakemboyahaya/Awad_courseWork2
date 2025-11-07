<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;

class DoctorAuthController extends Controller
{
    // Show form for password setup/login
    public function showSetupForm()
    {
        return view('doctor.setup-password');
    }

    // Handle doctor login or password setup
    public function handleAuth(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $doctor = Doctor::where('name', $request->name)
                        ->where('email', $request->email)
                        ->first();

        if (!$doctor) {
            return back()->withErrors(['email' => 'Doctor not found with that name and email.']);
        }

        // If password not yet set → set it now
        if (!$doctor->password) {
            $doctor->password = Hash::make($request->password);
            $doctor->save();
        }

        // Attempt login
        if (Hash::check($request->password, $doctor->password)) {
            session(['doctor_id' => $doctor->id]); // session-based login
            return redirect()->route('doctor.dashboard')->with('success', 'Welcome Dr. ' . $doctor->name . '!');
        }

        return back()->withErrors(['password' => 'Incorrect password.']);
    }

    // Dashboard — retrieves ALL appointments
    public function dashboard()
    {
        if (!session('doctor_id')) {
            return redirect()->route('doctor.setupPassword')->withErrors(['auth' => 'Please log in first.']);
        }

        $appointments = Appointment::orderBy('preferredDate', 'asc')->get();

        $pendingCount = Appointment::where('status', 'pending')->count();
        $approvedCount = Appointment::where('status', 'approved')->count();
        $rejectedCount = Appointment::where('status', 'rejected')->count();

        return view('doctor.dashboard', compact('appointments', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    // Approve appointment
    public function updateAppointmentStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'approved';
        $appointment->save();

        return back()->with('success', 'Appointment approved successfully!');
    }

    // Delete appointment
    public function deleteAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return back()->with('success', 'Appointment deleted successfully!');
    }
}
