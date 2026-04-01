<x-layout.admin-layout :title="$title">
    <div class="content">
        <div class="page-header">
            <x-admin.breadcrumbs title="{{ $title }}" />
            <x-admin.back-button name="Back" href="{{ $back_url }}" />
        </div>
        <livewire:admin.service.service-create-edit :service="$service" />
    </div>
</x-layout.admin-layout>
