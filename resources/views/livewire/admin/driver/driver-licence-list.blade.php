<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        

        <div class="table-responsive ">
            <table class="table datanew">
                <thead>
                    <tr>

                        <th>Sl No</th>
                        <th>Driver Name</th>
                        <th>License No</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($licences as $key=>$licence)
                        <tr>
                            @php
                                $item = $licences->perPage() * ($licences->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td> {{ $licence->user->name }}</td>
                            <td> {{ $licence->licence_no }}</td>
                            <td><span
                                    class="badge badge-{{ $licence->active == 1 ? 'linesuccess' : 'linedanger ' }} cursor-pointer"
                                    wire:click="changeStatusConfirm({{ $licence->id }})">{{ $licence->active == 1 ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="action-table-data">
                                <div class="edit-delete-action">

                                    <a class="me-2 p-2" href="{{ route('drivers.licence.edit', ['driver' => $licence->user_id,'id' => $licence->id]) }}">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $licences->links() }}
        </div>
    </div>
</div>
<!-- /product list -->
