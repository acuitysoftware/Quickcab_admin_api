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
                        <th>Name</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonials as $key=>$testimonial)
                        <tr>
                            @php
                                $item = $testimonials->perPage() * ($testimonials->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td>{{ $testimonial->name }}</td>
                            <td>
                                <span class="d-flex profile-img"><img src="{{ $testimonial->image_path }}" alt=""></span>
                            </td>
                            <td><span
                                    class="badge badge-{{ $testimonial->active == 1 ? 'linesuccess' : 'linedanger ' }} cursor-pointer"
                                    wire:click="changeStatusConfirm({{ $testimonial->id }})">{{ $testimonial->active == 1 ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="action-table-data">
                                <div class="edit-delete-action">

                                    <a class="me-2 p-2"
                                        href="{{ route('testimonials.edit', ['testimonial' => $testimonial->id]) }}">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <a class="p-2" href="javascript:void(0);"
                                        wire:click="deleteAttempt({{ $testimonial->id }})">
                                        <i class="fa-regular fa-trash-can"></i>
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
            {{ $testimonials->links() }}
        </div>
    </div>
</div>
<!-- /product list -->
