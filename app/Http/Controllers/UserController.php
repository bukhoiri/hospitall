<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Doctor;
use App\Models\Appointment;

class UserController extends Controller
{
    public function Dashboard()
    {
        if (Auth::check() && Auth::user()->user_type == 'user') {
            return view('dashboard');
        } elseif (Auth::check() && Auth::user()->user_type == 'admin') {
            return view('admin.dashboard');
        } else {
            return redirect('/');
        }
    }

    public function Index()
    {
        $doctors = Doctor::all();
        return view('index', compact('doctors'));
    }

    public function allDoctors()
    {
        $doctors = Doctor::all();
        return view('doctors', compact('doctors'));
    }

    public function MakeAnAppointment(Request $request)
    {
        $appointment = new Appointment();
        $appointment->full_name = $request->full_name;
        $appointment->email_address = $request->email_address;
        $appointment->submission_date = $request->submission_date;
        $appointment->speciality = $request->speciality;
        $appointment->number = $request->number;

        // PERBAIKAN: samakan nama field (masssage → massage)
        $appointment->massage = $request->massage;

        $appointment->save();

        // PERBAIKAN: with harus pakai koma, bukan titik
        return redirect()->back()->with('appointment_message', 'your request submitted successfuly!');
    }
}
