<div class="form-group">
    <label for="name">Nama Pelanggan*</label>
    <input
        class="form-input"
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $customer->name ?? '') }}"
        required
    >
    @error('name')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email Kontak</label>
    <input
        class="form-input"
        type="email"
        id="email"
        name="email"
        value="{{ old('email', $customer->email ?? '') }}"
    >
    @error('email')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="phone">Nomor HP</label>
    <input
        class="form-input"
        type="text"
        id="phone"
        name="phone"
        value="{{ old('phone', $customer->phone ?? '') }}"
    >
    @error('phone')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="company">Perusahaan</label>
    <input
        class="form-input"
        type="text"
        id="company"
        name="company"
        value="{{ old('company', $customer->company ?? '') }}"
    >
    @error('company')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="country">Negara*</label>
    <input
        class="form-input"
        type="text"
        id="country"
        name="country"
        value="{{ old('country', $customer->country ?? '') }}"
        required
    >
    @error('country')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="address">Alamat</label>
    <textarea
        class="form-input"
        id="address"
        name="address"
        rows="4"
    >{{ old('address', $customer->address ?? '') }}</textarea>
    @error('address')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>