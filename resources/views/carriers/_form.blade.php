
<div class="carrier-form">
    <div class="form-grid">
        <div class="form-group">
            <label>Carrier Name *</label>
            <input type="text" name="name"
                value="{{ old('name', $carrier->name ?? '') }}"
                placeholder="Example: DHL Express" required>
            @error('name') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label>Carrier Code *</label>
            <input type="text" name="code"
                value="{{ old('code', $carrier->code ?? '') }}"
                placeholder="Example: DHL" required>
            @error('code') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label>Contact Email</label>
            <input type="email" name="contact_email"
                value="{{ old('contact_email', $carrier->contact_email ?? '') }}"
                placeholder="contact@example.com">
            @error('contact_email') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone"
                value="{{ old('phone', $carrier->phone ?? '') }}"
                placeholder="+62 ...">
            @error('phone') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group full">
            <label>Website</label>
            <input type="url" name="website"
                value="{{ old('website', $carrier->website ?? '') }}"
                placeholder="https://example.com">
            @error('website') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group full">
            <label>Carrier Status *</label>
            <select name="is_active" required>
                <option value="1"
                    {{ (string) old('is_active', isset($carrier) ? (int) $carrier->is_active : 1) === '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0"
                    {{ (string) old('is_active', isset($carrier) ? (int) $carrier->is_active : 1) === '0' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>
            @error('is_active') <small class="error">{{ $message }}</small> @enderror
        </div>
    </div>
</div>
