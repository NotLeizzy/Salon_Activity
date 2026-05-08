<x-app-layout>

    <div class="container py-4">

        <h3>Appointments 💜</h3>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#create">New Appointment</button>

        <table class="table">
            <tr>
                <th>Customer</th>
                <th>Service</th>
                <th>Price</th>
                <th>Date</th>
            </tr>

            @foreach($appointments as $a)
            <tr>
                <td>{{ $a->customer_name }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td>₱{{ number_format($a->service_price,2) }}</td>
                <td>{{ $a->appointment_time }}</td>
            </tr>
            @endforeach

        </table>

    </div>

    <!-- CREATE -->
    <div class="modal fade" id="create">
        <div class="modal-dialog">
            <div class="modal-content p-3">

                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf

                    <label>Customer Name</label>
                    <input name="customer_name" class="form-control mb-2">

                    <label>Email</label>
                    <input name="email" class="form-control mb-2">

                    <label>Contact</label>
                    <input name="contact_number" class="form-control mb-2">

                    <label>Service</label>
                    <select name="service_id" class="form-control mb-2">
                        @foreach($services as $s)
                        <option value="{{ $s->id }}">{{ $s->service_name }} (₱{{ $s->price }})</option>
                        @endforeach
                    </select>

                    <label>Date</label>
                    <input type="datetime-local" name="appointment_time" class="form-control mb-2">

                    <button class="btn btn-primary">Save</button>
                </form>

            </div>
        </div>
    </div>

</x-app-layout>