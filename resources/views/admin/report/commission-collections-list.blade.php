<x-layout.admin-layout :title="$title">
    <div class="content">
        <div class="page-header">
            <x-admin.breadcrumbs title="{{ $title }}" />
            <div class="page-btn">
                {{-- <a href="{{ $create_url }}" class="btn btn-added"><i data-feather="plus-circle" class="me-2"></i>Add
                    New</a> --}}
            </div>
        </div>
        <livewire:admin.report.commission-collection-list />
    </div>

</x-layout.admin-layout>
