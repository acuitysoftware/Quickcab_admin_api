<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        <div class="card" id="filter_inputs" style="display: block;">
            <div class="card-body pb-0">
                <div class="row">
                    <x-admin.search-input />
                    <x-admin.search-from-date wire:model.live="searchFromDate" placeholder="From Date" />
                    <x-admin.search-from-date wire:model.live="searchToDate" placeholder="To Date" />
                    {{-- <x-admin.search-from-date /> --}}

                </div>
            </div>
        </div>

        <div class="table-responsive ">
            <table class="table datanew">
                <thead>
                    <tr>

                        <th>Sl No</th>
                        <th>Registration Date</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>DOB</th>
                        <th>Gender</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $key=>$user)
                        <tr>
                            @php
                                $item = $users->perPage() * ($users->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td>{{ date('d.m.Y', strtotime($user->joining_date)) }}</td>

                            <td>
                                <span class="d-flex profile-img"><img src="{{ $user->image_path }}" alt=""></span>

                            </td>
                            <td> {{ $user->name }}</td>
                            <td> {{ $user->email }}</td>
                            <td> {{ $user->phone }}</td>
                            <td> @if($user->dob){{ date('d/m/Y', strtotime($user->dob)) }}@endif</td>
                            <td> {{ $user->gender }}</td>
                            <td><span
                                    class="badge badge-{{ $user->active == 1 ? 'linesuccess' : 'linedanger ' }} cursor-pointer"
                                    wire:click="changeStatusConfirm({{ $user->id }})">{{ $user->active == 1 ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="action-table-data">
                                <div class="edit-delete-action">

                                    <a class="me-2 p-2" href="{{ route('users.edit', ['user' => $user->id]) }}">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <a class="p-2" href="javascript:void(0);"
                                        wire:click="deleteAttempt({{ $user->id }})">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $users->links() }}
        </div>
    </div>
</div>
<!-- /product list -->
