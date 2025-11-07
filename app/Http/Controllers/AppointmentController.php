<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'department' => 'required|string',
            'preferredDate' => 'required|date',
            'message' => 'nullable|string'
        ]);


        // Create the appointment
        $appointment = new Appointment();
        $appointment->firstName = $validatedData['firstName'];
        $appointment->lastName = $validatedData['lastName'];
        $appointment->email = $validatedData['email'];
        $appointment->phone = $validatedData['phone'];
        $appointment->department = $validatedData['department'];
        $appointment->preferredDate = $validatedData['preferredDate'];
        $appointment->message = $validatedData['message'] ?? '';
        $appointment->status = 'pending';
        $appointment->save();

        return back()->with('success', 'Your appointment has been booked successfully! We will contact you soon to confirm the details.');
    }
}