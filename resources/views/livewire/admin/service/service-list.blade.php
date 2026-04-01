<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        <div class="card" id="filter_inputs" style="display: block;">
            <div class="card-body pb-0">
                <div class="row">
                    <x-admin.search-input />

                </div>
            </div>
        </div>

        <div class="table-responsive ">
            <table class="table datanew">
                <thead>
                    <tr>

                        <th>Sl No</th>
                        <th>Service Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $key=>$service)
                        <tr>
                            @php
                                $item = $services->perPage() * ($services->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td>{{ $service->name }}</td>
                            <td><span
                                    class="badge badge-{{ $service->active == 1 ? 'linesuccess' : 'linedanger ' }} cursor-pointer"
                                    wire:click="changeStatusConfirm({{ $service->id }})">{{ $service->active == 1 ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="action-table-data">
                                <div class="edit-delete-action">

                                    <a class="me-2 p-2"
                                        href="{{ route('services.edit', ['service' => $service->id]) }}">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <a class="p-2" href="javascript:void(0);"
                                        wire:click="deleteAttempt({{ $service->id }})">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $services->links() }}
        </div>
    </div>
</div>
<!-- /product list -->
