
<x-layout.admin-layout :title="$title">
    <div class="content">
        <div class="page-header">
            <x-admin.breadcrumbs title="{{$title}}" />
            <x-admin.back-button name="Back" href="{{ $back_url }}" />	
        </div>
        @if($cms->slug == "terms-and-policy")
        <livewire:admin.cms.cms-edit :cms="$cms"/>  
        @else
        <livewire:admin.cms.service-cms-edit :cms="$cms"/>  
        @endif
    </div>
</x-layout.admin-layout>