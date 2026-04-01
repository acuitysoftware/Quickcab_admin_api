<x-layout.admin-layout :title="$title">
    <div class="content">
        <div class="page-header">
            <x-admin.breadcrumbs title="{{$title}}" />
           
        </div>
            <livewire:admin.cms.cms-list/>  
    </div>
</x-layout.admin-layout>