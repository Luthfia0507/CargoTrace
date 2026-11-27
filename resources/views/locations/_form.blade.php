
@foreach($fields as $field)

    @php
        $name = $field['name'];
        $type = strtolower($field['type_name'] ?? 'varchar');

        $inputType = 'text';

        if (
            str_contains($type, 'int') ||
            str_contains($type, 'decimal') ||
            str_contains($type, 'float') ||
            str_contains($type, 'double')
        ) {
            $inputType = 'number';
        } elseif (str_contains($type, 'date')) {
            $inputType = 'date';
        }

        $labels = [
            'name' => 'Nama Lokasi',
            'code' => 'Kode Lokasi',
            'city' => 'Kota',
            'state' => 'Provinsi',
            'country' => 'Negara',
            'address' => 'Alamat',
            'postal_code' => 'Kode Pos',
            'latitude' => 'Garis Lintang',
            'longitude' => 'Garis Bujur',
            'created_at' => 'Tanggal Dibuat',
            'updated_at' => 'Terakhir Diperbarui',
        ];

        $label = $labels[$name] ?? ucwords(str_replace('_', ' ', $name));
    @endphp

    <div class="form-group">

        <label for="{{ $name }}">
            {{ $label }}
            @if(!($field['nullable'] ?? true) && ($field['default'] ?? null) === null)
                <span style="color:#d96f78;">*</span>
            @endif
        </label>

        @if(str_contains($type, 'text'))
            <textarea
                id="{{ $name }}"
                name="{{ $name }}"
                class="form-input"
                rows="3"
            >{{ old($name, $location->$name ?? '') }}</textarea>
        @else
            <input
                type="{{ $inputType }}"
                id="{{ $name }}"
                name="{{ $name }}"
                class="form-input"
                value="{{ old($name, $location->$name ?? '') }}"
                @if(!($field['nullable'] ?? true) && ($field['default'] ?? null) === null)
                    required
                @endif
                @if($inputType === 'number')
                    step="any"
                @endif
            >
        @endif

        @error($name)
            <small class="field-error">{{ $message }}</small>
        @enderror

    </div>

@endforeach
