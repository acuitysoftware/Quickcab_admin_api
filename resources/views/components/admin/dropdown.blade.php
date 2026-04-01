@props(['placeHolderText'])
<select {!! $attributes->merge(['class' => 'select']) !!}>
    <dropdown-item :text="$placeHolderText"/>
    {{ $slot }}
</select>