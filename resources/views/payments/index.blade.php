<x-app-layout>

    <div class="container py-4">

        <h3>Payments 💜</h3>

        <table class="table table-bordered">

            <tr>
                <th>Customer</th>
                <th>Service</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            @foreach($appointments as $a)

            @php
            $payment = $a->payment;
            @endphp

            <tr>
                <td>{{ $a->customer_name }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td>₱{{ number_format($a->service_price,2) }}</td>

                <td>
                    @if($payment && $payment->payment_status == 'Paid')
                    <span class="badge bg-success">Paid</span>
                    @else
                    <span class="badge bg-danger">Not Paid</span>
                    @endif
                </td>

                <td>
                    @if(!$payment || $payment->payment_status != 'Paid')

                    <form method="POST" action="{{ route('payments.pay', $a->id) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">
                            Pay Now
                        </button>
                    </form>

                    @else
                    <button class="btn btn-secondary btn-sm" disabled>
                        Completed
                    </button>
                    @endif
                </td>
            </tr>

            @endforeach

        </table>

    </div>

</x-app-layout>