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
                        <th>Page Name</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $key=>$banner)
                        <tr>
                            @php
                                $item = $banners->perPage() * ($banners->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td>{{ $banner->page_name }}</td>
                            <td>
                                <span class="d-flex profile-img"><img src="{{ $banner->image_path }}" alt=""></span>
                            </td>
                            <td><span
                                    class="badge badge-{{ $banner->active == 1 ? 'linesuccess' : 'linedanger ' }}"
                                   >{{ $banner->active == 1 ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="action-table-data">
                                <div class="edit-delete-action">

                                    <a class="me-2 p-2"
                                        href="{{ route('banners.edit', ['banner' => $banner->id]) }}">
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
            {{ $banners->links() }}
        </div>
    </div>
</div>
<!-- /product list -->
