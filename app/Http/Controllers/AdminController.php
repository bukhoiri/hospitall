<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Appointment;
class AdminController extends Controller
{
    public function addDoctors()
    {
        return view('admin.add_doctors');
    }

    public function postAddDoctors(Request $request)
    {
        $doctor = new Doctor();
        $doctor->doctors_name = $request->doctors_name;
        $doctor->doctors_phone = $request->doctors_phone;
        $doctor->speciality = $request->speciality;

        // perbaiki typo
        $doctor->room_number = $request->room_number;

        $image = $request->doctor_image; //admin.jpg = 12345.jpg

        if ($image) {
            // perbaiki typo getClientOriginalExtension
            $image_name = time() . '.' . $image->getClientOriginalExtension();
            $doctor->doctor_image = $image_name;
        }

        // simpan dulu
        $doctor->save();

        // hapus save() kedua, tetapi tetap jaga struktur if
        if ($image) {
            $request->doctor_image->move('project_img', $image_name);
        }

        // perbaiki with()
        return redirect()->back()->with('doctor_addmessage', 'Doctor Added Successfully!');
    }
    public function viewDoctors()
    {

        $doctors = Doctor::all();
        return view('admin.view_doctors', compact('doctors'));
    }
    public function deleteDoctor($id)
    {
        $doctor = Doctor::findOrfail($id);

        $doctor->delete();
        return redirect()->back();
    }
     public function updateDoctor($id)
    {
        $doctor = Doctor::findOrfail($id);
        return view ('admin.update_doctors',compact('doctor'));
    }
    public function postUpdateDoctor(Request $request,$id){
        $doctor = Doctor::findOrfail($id);
         $doctor->doctors_name = $request->doctors_name;
        $doctor->doctors_phone = $request->doctors_phone;
        $doctor->speciality = $request->speciality;

        // perbaiki typo
        $doctor->room_number = $request->room_number;

        $image = $request->doctor_image; //admin.jpg = 12345.jpg

        if ($image) {
            // perbaiki typo getClientOriginalExtension
            $image_name = time() . '.' . $image->getClientOriginalExtension();
            $doctor->doctor_image = $image_name;
        }

        // simpan dulu
        $doctor->save();

        // hapus save() kedua, tetapi tetap jaga struktur if
        if ($image) {
            $request->doctor_image->move('project_img', $image_name);
        }

        // perbaiki with()
        return redirect()->back()->with('doctor_updatemessage', 'Updatet Successfully!');
    }
   public function viewAppointments(){
    $appointments = Appointment::all();
    return view('admin.view_appointments', compact('appointments'));
}
    public function changeStatus(Request $request, $id)
{
    $appointment = Appointment::findOrFail($id);

    // ambil input status
    $appointment->status = $request->status;

    $appointment->save();

    return redirect()->back();
}
    

}
