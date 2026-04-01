<x-admin-layout :title="$title">
<div class="page-content wrapper">
    <div class="container-fluid">

        <!-- start page title -->
        <x-admin.breadcrumbs title="{{$title}}" />
        <!-- end page title -->
        <livewire:admin.gallery.gallery-create-edit :gallery="$gallery"/>
    
    </div>
</div>
</x-admin-layout>
