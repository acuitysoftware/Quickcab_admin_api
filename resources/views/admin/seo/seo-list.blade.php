<x-layout.admin-layout :title="$title">
    <div class="content">
        <div class="page-header">
            <x-admin.breadcrumbs title="{{$title}}" />
            <div class="page-btn">
                
            </div>	
        </div>
            <livewire:admin.seo.seo-list/> 
    </div>
</x-layout.admin-layout>