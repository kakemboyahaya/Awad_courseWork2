<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show_AdminDashboard(Request $request)
    {
        $doctors = Doctor::all();
        
        $filter = $request->get('filter', 'all');
        
        $appointments = \App\Models\Appointment::query();
        
        switch ($filter) {
            case 'pending':
                $appointments->where('status', 'pending');
                break;
            case 'approved':
                $appointments->where('status', 'approved');
                break;
            case 'rejected':
                $appointments->where('status', 'rejected');
                break;
        }
        
        $appointments = $appointments->orderBy('preferredDate')->get();
        
        // Get counts for the summary
        $totalCount = \App\Models\Appointment::count();
        $pendingCount = \App\Models\Appointment::where('status', 'pending')->count();
        $approvedCount = \App\Models\Appointment::where('status', 'approved')->count();
        $rejectedCount = \App\Models\Appointment::where('status', 'rejected')->count();
        
        return view('AdminDashboard', compact(
            'doctors',
            'appointments',
            'filter',
            'totalCount',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.edit-doctor', compact('doctor'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email,'.$id,
            'specialty' => 'required|string|max:255',
        ]);

        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->only(['name', 'email', 'specialty']));

        return redirect()->route('admin.dashboard')->with('success', 'Doctor updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        
        return redirect()->route('admin.dashboard')->with('success', 'Doctor deleted successfully');
    }
}
