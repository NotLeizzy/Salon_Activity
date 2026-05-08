<?php
namespace App\Http\Controllers;

use App\Models\Appointments;
use App\Models\Services;
use Illuminate\Http\Request;

class AppointmentsController extends Controller
{
    public function index()
    {
        $appointments = Appointments::with('service')->get();
        $services = Services::all();

        return view('appointments.index', compact('appointments', 'services'));
    }

    public function store(Request $request)
    {
        $service = Services::findOrFail($request->service_id);

        $request->validate([
            'customer_name' => 'required',
            'email' => 'required|email',
            'contact_number' => 'required',
            'service_id' => 'required',
            'appointment_time' => 'required',
        ]);

        Appointments::create([
            'customer_name' => $request->customer_name,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            'service_id' => $request->service_id,
            'appointment_time' => $request->appointment_time,
            'service_price' => $service->price, // AUTO PASS ₱
        ]);

        return back()->with('success', 'Appointment created');
    }

    public function update(Request $request, Appointments $appointment)
    {
        $appointment->update($request->all());

        return back()->with('success', 'Appointment updated');
    }

    public function destroy(Appointments $appointment)
    {
        $appointment->delete();

        return back()->with('success', 'Appointment deleted');
    }
}
