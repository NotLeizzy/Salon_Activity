<x-app-layout>

    <div class="container py-4">

        <h3 class="text-purple">Services 💜</h3>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#create">Add Service</button>

        <table class="table table-bordered bg-white">
            <tr>
                <th>Name</th>
                <th>Price (₱)</th>
                <th>Duration</th>
                <th>Actions</th>
            </tr>

            @foreach($services as $s)
            <tr>
                <td>{{ $s->service_name }}</td>
                <td>₱{{ number_format($s->price,2) }}</td>
                <td>{{ $s->duration }}</td>
                <td>
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $s->id }}">Edit</button>
                    <form method="POST" action="{{ route('services.destroy',$s->id) }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>

    </div>

    <!-- CREATE -->
    <div class="modal fade" id="create">
        <div class="modal-dialog">
            <div class="modal-content p-3">

                <form method="POST" action="{{ route('services.store') }}">
                    @csrf

                    <label>Service Name</label>
                    <input name="service_name" class="form-control mb-2">

                    <label>Price</label>
                    <input name="price" class="form-control mb-2">

                    <label>Duration (Description)</label>
                    <input name="duration" class="form-control mb-2">

                    <label>Description</label>
                    <textarea name="description" class="form-control mb-2"></textarea>

                    <button class="btn btn-primary">Save</button>
                </form>

            </div>
        </div>
    </div>

</x-app-layout>