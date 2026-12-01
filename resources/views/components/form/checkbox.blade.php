{{-- Checkbox dengan label. Style input bisa di-overwrite lewat atribut class. --}}
@props(['name'])

<label class="flex items-center gap-2.5 text-sm font-medium text-stone-600">
    <input type="checkbox" name="{{ $name }}" @checked(old($name))
        {{ $attributes->merge(['class' => 'size-4 rounded border-stone-300 text-brand-orange focus:ring-0 focus:ring-offset-0']) }}>
    {{ $slot }}
</label>
