@props(['type' => 'text', 'label', 'name'])

<div class="auth-field">
  <label for="{{ $name }}">{{ $label }}</label>
  <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" {{ $attributes }}>
</div>