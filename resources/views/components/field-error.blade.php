{{-- Mensaje de validación de un campo. bag: bolsa de errores con nombre (validateWithBag) --}}
@props(['name', 'bag' => 'default'])
@error($name, $bag)
    <p {{ $attributes->class('mt-1 text-xs text-rose-400') }}>{{ $message }}</p>
@enderror
