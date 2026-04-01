<x-admin-layout :title="$title">
    <div class="page-content wrapper">
        <div class="container-fluid">
            <x-admin.breadcrumbs title="{{$title}}" />
            <livewire:admin.slider.slider-list/>
        </div>
    </div>
</x-admin-layout>
