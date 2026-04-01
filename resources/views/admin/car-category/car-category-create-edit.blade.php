<x-layout.admin-layout :title="$title">
    <div class="content">
        <div class="page-header">
            <x-admin.breadcrumbs title="{{$title}}" />
            <x-admin.back-button name="Back" href="{{ $back_url }}" />	
        </div>
            <livewire:admin.car-category.car-category-create-edit :car_category="$car_category"/>   
    </div>
</x-layout.admin-layout>