<x-layout.admin-layout :title="$title">
    <div class="content">
        <div class="page-header">
            <x-admin.breadcrumbs title="{{ $title }}" />
            <x-admin.back-button name="Back" href="{{ $back_url }}" />
        </div>
        <livewire:admin.driver.driver-licence-edit :driver="$driver" :licence="$licence"/>
    </div>
</x-layout.admin-layout>
