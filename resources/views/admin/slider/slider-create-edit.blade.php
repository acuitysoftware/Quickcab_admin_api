<x-admin-layout :title="$title">
<div class="page-content wrapper">
    <div class="container-fluid">

        <!-- start page title -->
        <x-admin.breadcrumbs title="{{$title}}" />
        <!-- end page title -->
        <livewire:admin.slider.slider-create-edit :slider="$slider"/>
    
    </div>
</div>
</x-admin-layout>
