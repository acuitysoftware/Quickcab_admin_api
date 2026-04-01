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
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($seos as $key=>$seo)
                        <tr>
                            @php
                                $item = $seos->perPage() * ($seos->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td>{{ $seo->name }}</td>
                            <td><span
                                    class="badge badge-{{ $seo->active == 1 ? 'linesuccess' : 'linedanger ' }}"
                                   >{{ $seo->active == 1 ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="action-table-data">
                                <div class="edit-delete-action">

                                    <a class="me-2 p-2"
                                        href="{{ route('seos.edit', ['seo' => $seo->id]) }}">
                                        <i class="fa-regular fa-pen-to-square"></i>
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
            {{ $seos->links() }}
        </div>
    </div>
</div>
<!-- /product list -->
