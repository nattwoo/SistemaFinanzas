{{-- Superficie de cristal esmerilado. <x-glass-card as="section" class="rounded-3xl p-6"> --}}
@props(['as' => 'div'])
<{{ $as }} {{ $attributes->class('glass-card') }}>{{ $slot }}</{{ $as }}>
