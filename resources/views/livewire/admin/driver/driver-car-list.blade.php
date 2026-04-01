<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        

        <div class="table-responsive ">
            <table class="table datanew">
                <thead>
                    <tr>

                        <th>Sl No</th>
                        <th>Driver Name</th>
                        <th>Registration No</th>
                        <th>Model</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cars as $key=>$car)
                        <tr>
                            @php
                                $item = $cars->perPage() * ($cars->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td> {{ $car->user->name }}</td>
                            <td> {{ $car->registration_no }}</td>
                            <td> {{ $car->car_model->model_name }}</td>
                            <td><span
                                    class="badge badge-{{ $car->active == 1 ? 'linesuccess' : 'linedanger ' }} cursor-pointer"
                                    wire:click="changeStatusConfirm({{ $car->id }})">{{ $car->active == 1 ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="action-table-data">
                                <div class="edit-delete-action">

                                    <a class="me-2 p-2" href="{{ route('drivers.cars.edit', ['driver' => $car->user_id,'id' => $car->id]) }}">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $cars->links() }}
        </div>
    </div>
</div>
<!-- /product list -->
