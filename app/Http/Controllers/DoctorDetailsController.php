<?php

namespace App\Http\Controllers;

use App\Models\DoctorDetails;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        // Validate inputs. Username is optional. Admin does not set passwords here.
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email',
            'username' => 'nullable|string|max:255|unique:doctors,username',
            'specialty' => 'required|string|max:255',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'specialty' => $request->specialty,
        ];

        if ($request->filled('username')) {
            $data['username'] = $request->username;
        }

        Doctor::create($data);

        // Optionally, you could email credentials or a setup link to the doctor here.
        return back()->with('success', 'Doctor added successfully.');
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DoctorDetails  $doctorDetails
     * @return \Illuminate\Http\Response
     */
    public function show(DoctorDetails $doctorDetails)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DoctorDetails  $doctorDetails
     * @return \Illuminate\Http\Response
     */
    public function edit(DoctorDetails $doctorDetails)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DoctorDetails  $doctorDetails
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DoctorDetails $doctorDetails)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DoctorDetails  $doctorDetails
     * @return \Illuminate\Http\Response
     */
    public function destroy(DoctorDetails $doctorDetails)
    {
        //
    }
}
