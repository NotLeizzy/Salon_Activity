<x-app-layout>

<div class="container py-4">

    <h2 class="mb-4 fw-bold">Salon Dashboard</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Services</h5>
                    <h2>{{ \App\Models\Services::count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Appointments</h5>
                    <h2>{{ \App\Models\Appointments::count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Payments</h5>
                    <h2>{{ \App\Models\Payments::count() }}</h2>
                </div>
            </div>
        </div>

    </div>

</div>

</x-app-layout>