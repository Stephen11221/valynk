@php
    $savedValue = $type === 'date' ? $record->{$field}?->toDateString() : $record->{$field};
    $value = old($field, $savedValue);
    $value = is_scalar($value) ? (string) $value : '';
@endphp
<label class="institution-editor-field">
    <span>{{ $label }}</span>
    @if ($type === 'select')
        <select name="{{ $field }}" @required($required) @error($field) aria-invalid="true" aria-describedby="error-{{ $field }}" @enderror>
            <option value="">Select {{ strtolower($label) }}</option>
            @foreach ($constraint as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected($value === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input name="{{ $field }}" type="{{ $type }}" value="{{ $value }}" @required($required)
            @if ($type === 'text') maxlength="{{ $constraint }}" @endif
            @if ($type === 'number') min="0" max="{{ $constraint }}" @endif
            @error($field) aria-invalid="true" aria-describedby="error-{{ $field }}" @enderror>
    @endif
    @error($field)<small id="error-{{ $field }}" class="institution-field-error">{{ $message }}</small>@enderror
</label>
