
{{-- ==========================================
     LOCATION SEARCH
========================================== --}}

<style>
    .location-search-wrapper {
        display: flex;
        gap: 8px;
        align-items: stretch;
    }

    .location-search-wrapper .form-input {
        flex: 1;
        min-width: 0;
    }

    .location-search-btn {
        padding: 0 18px;
        border: 1px solid #8bbde8;
        border-radius: 8px;
        background: #8bbde8;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .location-search-btn:hover {
        background: #6fa9dc;
        border-color: #6fa9dc;
    }

    .location-search-btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .location-search-btn:focus-visible {
        outline: 3px solid rgba(139, 189, 232, 0.25);
        outline-offset: 2px;
    }

    .location-search-result {
        display: block;
        width: 100%;
        padding: 11px 13px;
        margin-bottom: 7px;
        text-align: left;
        background: #fff;
        border: 1px solid #e2eaf1;
        border-radius: 8px;
        cursor: pointer;
        color: #334155;
        transition: all 0.2s ease;
    }

    .location-search-result:hover {
        background: #f3f8fd;
        border-color: #8bbde8;
    }

    .location-search-result strong {
        display: block;
        font-size: 13px;
        font-weight: 600;
    }

    .location-search-result small {
        display: block;
        margin-top: 4px;
        color: #718096;
        font-size: 11px;
        line-height: 1.5;
    }

    .location-help-text {
        display: block;
        margin-top: 6px;
        color: #718096;
        font-size: 12px;
    }

    #location-search-status {
        margin-top: 9px;
        color: #64748b;
        font-size: 12px;
    }

    #location-search-results {
        display: none;
        margin-top: 10px;
    }

    #location-map {
        width: 100%;
        height: 370px;
        border: 1px solid #dce5ed;
        border-radius: 12px;
        z-index: 1;
    }

    @media (max-width: 480px) {
        .location-search-wrapper {
            gap: 6px;
        }

        .location-search-btn {
            padding: 0 13px;
        }
    }
</style>

<div class="form-group">
    <label for="location-search">Cari Lokasi</label>

    <div class="location-search-wrapper">
        <input
            type="text"
            id="location-search"
            class="form-input"
            placeholder="Contoh: Pelabuhan Merak, Bandara Kualanamu..."
        >

        <button
            type="button"
            id="location-search-btn"
            class="location-search-btn"
        >
            Cari
        </button>
    </div>

    <small class="location-help-text">
        Cari nama pelabuhan, gudang, bandara, atau alamat.
    </small>

    <div id="location-search-status"></div>
    <div id="location-search-results"></div>
</div>


{{-- ==========================================
     TRANSPORT MODE AND SCOPE
========================================== --}}

<div class="form-group">
    <label for="transport-mode">Moda Transportasi</label>

    <select id="transport-mode" class="form-input">
        <option value="port">Laut - Pelabuhan</option>
        <option value="warehouse">Darat - Gudang Ekspedisi</option>
        <option value="airport">Udara - Bandara</option>
    </select>

    <small class="location-help-text">
        Jenis lokasi akan disesuaikan dengan moda transportasi.
    </small>
</div>

<div class="form-group">
    <label for="scope-choice">Cakupan Operasional</label>

    <select id="scope-choice" class="form-input">
        <option value="National">Nasional</option>
        <option value="International">Internasional</option>
    </select>
</div>


{{-- ==========================================
     MAP
========================================== --}}

<div class="form-group">
    <label>Peta Lokasi</label>

    <div id="location-map"></div>

    <small class="location-help-text">
        Pilih hasil pencarian atau klik peta untuk menentukan posisi.
        Marker juga dapat digeser.
    </small>
</div>


{{-- ==========================================
     DYNAMIC DATABASE FIELDS
========================================== --}}

@foreach($fields as $field)

    @php
        $name = $field['name'];
        $type = strtolower($field['type_name'] ?? 'varchar');

        $labels = [
            'name' => 'Nama Lokasi',
            'code' => 'Kode Lokasi',
            'type' => 'Tipe Lokasi',
            'scope' => 'Cakupan',
            'city' => 'Kota',
            'state' => 'Provinsi',
            'province' => 'Provinsi',
            'country' => 'Negara',
            'address' => 'Alamat Lengkap',
            'postal_code' => 'Kode Pos',
            'latitude' => 'Garis Lintang (Latitude)',
            'longitude' => 'Garis Bujur (Longitude)',
            'created_at' => 'Tanggal Dibuat',
            'updated_at' => 'Terakhir Diperbarui',
        ];

        $label = $labels[$name] ?? ucwords(str_replace('_', ' ', $name));

        $required = !($field['nullable'] ?? true)
            && ($field['default'] ?? null) === null;
    @endphp

    <div class="form-group">

        <label for="{{ $name }}">
            {{ $label }}

            @if($required && $name !== 'code')
                <span style="color:#d96f78;">*</span>
            @endif
        </label>

        {{-- KODE LOKASI --}}
        @if($name === 'code')

            <input
                type="text"
                id="code"
                name="code"
                class="form-input"
                value="{{ old('code', $location->code ?? '') }}"
                placeholder="Kode dibuat otomatis"
                readonly
                style="background:#f1f5f9; font-weight:700; letter-spacing:1px;"
            >

            <small class="location-help-text">
                Kode dibuat otomatis berdasarkan nama lokasi, cakupan,
                dan wilayah.
            </small>

        {{-- TIPE DAN CAKUPAN --}}
        @elseif($name === 'type' || $name === 'scope')

            <input
                type="hidden"
                id="{{ $name }}"
                name="{{ $name }}"
                value="{{ old($name, $location->$name ?? ($name === 'type' ? 'port' : 'National')) }}"
            >

        {{-- TEXTAREA --}}
        @elseif(str_contains($type, 'text'))

            <textarea
                id="{{ $name }}"
                name="{{ $name }}"
                class="form-input"
                rows="3"
                {{ $required ? 'required' : '' }}
            >{{ old($name, $location->$name ?? '') }}</textarea>

        {{-- INPUT BIASA --}}
        @else

            @php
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
            @endphp

            <input
                type="{{ $inputType }}"
                id="{{ $name }}"
                name="{{ $name }}"
                class="form-input"
                value="{{ old($name, $location->$name ?? '') }}"
                {{ $required && $name !== 'code' ? 'required' : '' }}
                @if($inputType === 'number')
                    step="any"
                @endif
                @if(in_array($name, ['latitude', 'longitude']))
                    readonly
                @endif
            >

        @endif

        @error($name)
            <small class="field-error">{{ $message }}</small>
        @enderror

    </div>

@endforeach


{{-- ==========================================
     LEAFLET MAP
========================================== --}}

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const get = id => document.getElementById(id);

    const searchInput = get('location-search');
    const searchButton = get('location-search-btn');
    const status = get('location-search-status');
    const resultsBox = get('location-search-results');

    const nameInput = get('name');
    const codeInput = get('code');
    const typeInput = get('type');
    const scopeInput = get('scope');

    const latitudeInput = get('latitude');
    const longitudeInput = get('longitude');

    if (!window.L || !latitudeInput || !longitudeInput) {
        if (status) {
            status.textContent = 'Peta tidak dapat dimuat.';
        }
        return;
    }

    // =====================================
    // MAP INITIALIZATION
    // =====================================

    const oldLat = parseFloat(latitudeInput.value);
    const oldLng = parseFloat(longitudeInput.value);

    const hasPosition =
        latitudeInput.value.trim() !== '' &&
        longitudeInput.value.trim() !== '' &&
        Number.isFinite(oldLat) &&
        Number.isFinite(oldLng);

    const initialPosition = hasPosition
        ? [oldLat, oldLng]
        : [-2.5, 118];

    const map = L.map('location-map').setView(
        initialPosition,
        hasPosition ? 15 : 5
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    const marker = L.marker(initialPosition, {
        draggable: true
    }).addTo(map);

    // =====================================
    // COORDINATES
    // =====================================

    function updateCoordinates(lat, lng) {

        latitudeInput.value = Number(lat).toFixed(7);
        longitudeInput.value = Number(lng).toFixed(7);

        marker.setLatLng([lat, lng]);
        map.setView([lat, lng], 16);
    }

    marker.on('dragend', function (event) {

        const position = event.target.getLatLng();

        latitudeInput.value = position.lat.toFixed(7);
        longitudeInput.value = position.lng.toFixed(7);

    });

    map.on('click', function (event) {

        updateCoordinates(
            event.latlng.lat,
            event.latlng.lng
        );

    });

    // =====================================
    // CODE GENERATOR PREVIEW
    // =====================================

    function abbreviate(value) {

        const aliases = {
            'SOEKARNO-HATTA': 'CGK',
            'SOEKARNO HATTA': 'CGK',
            'KUALANAMU': 'KNO',
            'CHANGI': 'CHG',
            'SINGAPORE': 'SGP'
        };

        let text = (value || '')
            .toUpperCase()
            .trim();

        for (const keyword in aliases) {
            if (text.includes(keyword)) {
                return aliases[keyword];
            }
        }

        const ignored = [
            'PELABUHAN',
            'BANDARA',
            'GUDANG',
            'EKSPEDISI',
            'AIRPORT',
            'PORT',
            'WAREHOUSE',
            'INTERNATIONAL',
            'INTERNASIONAL'
        ];

        let words = text
            .split(/[^A-Z0-9]+/)
            .filter(word => word && !ignored.includes(word));

        let result = words.map(word => {

            if (word.length <= 3) return word;

            return word.replace(/[AEIOU]/g, '');

        }).join('');

        return result.substring(0, 5) || 'LOC';
    }

    function regionCode() {

        const province = (get('state')?.value ||
            get('province')?.value || '').toUpperCase().trim();

        const country = (get('country')?.value || '').toUpperCase().trim();

        const provinces = {
            'BANTEN': 'BTN',
            'DKI JAKARTA': 'JKT',
            'JAKARTA': 'JKT',
            'JAWA BARAT': 'JBR',
            'JAWA TENGAH': 'JTG',
            'JAWA TIMUR': 'JTM',
            'SUMATERA UTARA': 'SUMUT',
            'SUMATERA BARAT': 'SUMBAR',
            'SUMATERA SELATAN': 'SUMSEL',
            'ACEH': 'ACH',
            'BALI': 'BALI',
            'RIAU': 'RIA',
            'LAMPUNG': 'LPG',
            'KALIMANTAN TIMUR': 'KALTIM',
            'KALIMANTAN BARAT': 'KALBAR',
            'KALIMANTAN SELATAN': 'KALSEL',
            'SULAWESI SELATAN': 'SULSEL',
            'SULAWESI UTARA': 'SULUT'
        };

        const countries = {
            'INDONESIA': 'ID',
            'SINGAPORE': 'SG',
            'MALAYSIA': 'MY',
            'THAILAND': 'TH',
            'CHINA': 'CN',
            'JAPAN': 'JP',
            'AUSTRALIA': 'AU',
            'UNITED STATES': 'US',
            'UNITED KINGDOM': 'UK'
        };

        if (country === 'INDONESIA' && province) {
            return provinces[province] || abbreviate(province);
        }

        return countries[country] || abbreviate(country);
    }

    function generateCodePreview() {

        if (!codeInput) return;

        const name = nameInput?.value || '';

        if (!name.trim()) {
            codeInput.value = '';
            return;
        }

        const scope = scopeInput?.value === 'International'
            ? 'I'
            : 'N';

        const code = [
            abbreviate(name),
            scope,
            regionCode()
        ].filter(Boolean).join('-');

        codeInput.value = code;
    }

    // =====================================
    // AUTOMATIC TYPE AND SCOPE
    // =====================================

    const transportSelect = get('transport-mode');

    if (transportSelect && typeInput) {

        transportSelect.value =
            typeInput.value.toLowerCase() || 'port';

        transportSelect.addEventListener('change', function () {
            typeInput.value = this.value;
        });

        typeInput.addEventListener('change', function () {
            transportSelect.value = this.value;
        });
    }

    const scopeChoice = get('scope-choice');

    if (scopeChoice && scopeInput) {

        scopeChoice.value = scopeInput.value || 'National';

        scopeChoice.addEventListener('change', function () {
            scopeInput.value = this.value;
            generateCodePreview();
        });

        scopeInput.addEventListener('change', function () {
            scopeChoice.value = this.value;
            generateCodePreview();
        });
    }

    // =====================================
    // SEARCH NOMINATIM
    // =====================================

    async function searchLocation() {

        const query = searchInput.value.trim();

        if (!query) {
            status.textContent = 'Silakan masukkan nama lokasi terlebih dahulu.';
            return;
        }

        searchButton.disabled = true;
        searchButton.textContent = 'Mencari...';

        status.textContent = 'Sedang mencari lokasi...';

        resultsBox.innerHTML = '';
        resultsBox.style.display = 'none';

        try {

            const url = new URL(
                'https://nominatim.openstreetmap.org/search'
            );

            url.searchParams.set('q', query);
            url.searchParams.set('format', 'jsonv2');
            url.searchParams.set('addressdetails', '1');
            url.searchParams.set('limit', '5');
            url.searchParams.set('accept-language', 'id');

            const response = await fetch(url.toString(), {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Pencarian gagal.');
            }

            const places = await response.json();

            if (!places.length) {
                status.textContent = 'Lokasi tidak ditemukan. Coba kata kunci lain.';
                return;
            }

            status.textContent = 'Silakan pilih lokasi yang sesuai:';
            resultsBox.style.display = 'block';

            places.forEach(function (place) {

                const item = document.createElement('button');

                item.type = 'button';
                item.className = 'location-search-result';

                const title = document.createElement('strong');
                title.textContent = place.name || 'Lokasi ditemukan';

                const description = document.createElement('small');
                description.textContent = place.display_name;

                item.appendChild(title);
                item.appendChild(description);

                item.addEventListener('click', function () {

                    const lat = parseFloat(place.lat);
                    const lng = parseFloat(place.lon);

                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                        return;
                    }

                    updateCoordinates(lat, lng);

                    const address = place.address || {};

                    const city =
                        address.city ||
                        address.town ||
                        address.village ||
                        address.municipality ||
                        address.county ||
                        '';

                    const province =
                        address.state ||
                        address.province ||
                        address.region ||
                        '';

                    const country = address.country || '';

                    const name = place.name ||
                        place.display_name.split(',')[0];

                    if (nameInput) {
                        nameInput.value = name;
                    }

                    if (get('address')) {
                        get('address').value = place.display_name || '';
                    }

                    if (get('city')) {
                        get('city').value = city;
                    }

                    if (get('state')) {
                        get('state').value = province;
                    } else if (get('province')) {
                        get('province').value = province;
                    }

                    if (get('country')) {
                        get('country').value = country;
                    }

                    if (get('postal_code')) {
                        get('postal_code').value = address.postcode || '';
                    }

                    generateCodePreview();

                    status.textContent =
                        'Lokasi berhasil dipilih. Silakan periksa kembali datanya.';

                    resultsBox.style.display = 'none';

                });

                resultsBox.appendChild(item);

            });

        } catch (error) {

            status.textContent =
                'Pencarian gagal. Silakan periksa koneksi internet dan coba kembali.';

            console.error(error);

        } finally {

            searchButton.disabled = false;
            searchButton.textContent = 'Cari';

        }
    }

    searchButton.addEventListener('click', searchLocation);

    searchInput.addEventListener('keydown', function (event) {

        if (event.key === 'Enter') {
            event.preventDefault();
            searchLocation();
        }

    });

    // =====================================
    // UPDATE CODE PREVIEW
    // =====================================

    [
        'name',
        'state',
        'province',
        'country'
    ].forEach(function (id) {

        const input = get(id);

        if (input) {
            input.addEventListener('input', generateCodePreview);
        }

    });

    generateCodePreview();

    setTimeout(function () {
        map.invalidateSize();
    }, 300);

});
</script>
