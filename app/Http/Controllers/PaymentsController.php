<?php

namespace App\Http\Controllers;

use App\Models\Payments;
use App\Models\Appointments;
use Illuminate\Http\Request;

class PaymentsController extends Controller
{
    public function index()
    {
        $appointments = Appointments::with('payment', 'service')->get();

        return view('payments.index', compact('appointments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required',
            'amount' => 'required|numeric',
            'payment_status' => 'required',
            'payment_method' => 'required',
            'payment_date' => 'required',
        ]);

        Payments::create($request->all());

        return back()->with('success', 'Payment recorded');
    }

    public function update(Request $request, Payments $payment)
    {
        $payment->update($request->all());

        return back()->with('success', 'Payment updated');
    }

    public function destroy(Payments $payment)
    {
        $payment->delete();

        return back()->with('success', 'Payment deleted');
    }

    public function pay($appointmentId)
    {
        $appointment = Appointments::findOrFail($appointmentId);

        Payments::updateOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'amount' => $appointment->service_price,
                'payment_status' => 'Paid',
                'payment_method' => 'Cash',
                'payment_date' => now(),
            ]
        );

        return back()->with('success', 'Payment completed!');
    }
}
