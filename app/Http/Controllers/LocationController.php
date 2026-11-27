<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;

class LocationController extends Controller
{
    private function fields()
    {
        $columns = Schema::getColumns('locations');

        return array_values(array_filter($columns, function ($column) {
            return !in_array($column['name'], [
                'id',
                'created_at',
                'updated_at'
            ]) && !($column['auto_increment'] ?? false);
        }));
    }

    private function validationRules()
    {
        $rules = [];

        foreach ($this->fields() as $field) {
            $name = $field['name'];
            $type = strtolower($field['type_name'] ?? 'varchar');

            $required = !($field['nullable'] ?? true)
                && ($field['default'] ?? null) === null;

            $rule = $required ? 'required' : 'nullable';

            if (in_array($name, ['type', 'scope'])) {
                $rules[$name] = $required
                    ? 'required|string|max:100'
                    : 'nullable|string|max:100';
                continue;
            }

            if ($name === 'code') {
                $rules[$name] = 'nullable|string|max:100';
                continue;
            }

            if (
                str_contains($type, 'int') ||
                str_contains($type, 'decimal') ||
                str_contains($type, 'float') ||
                str_contains($type, 'double')
            ) {
                $rule .= '|numeric';
            } elseif (str_contains($type, 'date')) {
                $rule .= '|date';
            } else {
                $rule .= '|string|max:1000';
            }

            $rules[$name] = $rule;
        }

        return $rules;
    }

    /**
     * Mengubah nama menjadi singkatan kode.
     */

    private function makeAbbreviation($value, $fallback = 'LOC')
    {
        $value = strtoupper(trim((string) $value));

        $aliases = [
            'SOEKARNO-HATTA' => 'CGK',
            'SOEKARNO HATTA' => 'CGK',
            'KUALANAMU' => 'KNO',
            'CHANGI' => 'CHG',
            'SINGAPORE' => 'SGP',
        ];

        foreach ($aliases as $keyword => $replacement) {
            if (str_contains($value, $keyword)) {
                return $replacement;
            }
        }

        $ignored = [
            'PELABUHAN',
            'BANDARA',
            'GUDANG',
            'EKSPEDISI',
            'AIRPORT',
            'PORT',
            'WAREHOUSE',
            'INTERNATIONAL',
            'INTERNASIONAL',
        ];

        $words = preg_split('/[^A-Z0-9]+/', $value, -1, PREG_SPLIT_NO_EMPTY);

        $words = array_values(array_filter($words, function ($word) use ($ignored) {
            return !in_array($word, $ignored);
        }));

        $result = '';

        foreach ($words as $word) {
            $result .= strlen($word) <= 3
                ? $word
                : preg_replace('/[AEIOU]/', '', $word);
        }

        return substr($result ?: $fallback, 0, 5);
    }

    /**
     * Membuat singkatan wilayah.
     */
    private function makeRegionCode($location)
    {
        $province = strtoupper(trim((string) ($location->state ?? '')));
        $country = strtoupper(trim((string) ($location->country ?? '')));
        $city = strtoupper(trim((string) ($location->city ?? '')));

        $provinceAliases = [
            'BANTEN' => 'BTN',
            'DKI JAKARTA' => 'JKT',
            'JAKARTA' => 'JKT',
            'JAWA BARAT' => 'JBR',
            'JAWA TENGAH' => 'JTG',
            'JAWA TIMUR' => 'JTM',
            'SUMATERA UTARA' => 'SUMUT',
            'SUMATERA BARAT' => 'SUMBAR',
            'SUMATERA SELATAN' => 'SUMSEL',
            'ACEH' => 'ACH',
            'BALI' => 'BALI',
            'RIAU' => 'RIA',
            'LAMPUNG' => 'LPG',
            'KALIMANTAN TIMUR' => 'KALTIM',
            'KALIMANTAN BARAT' => 'KALBAR',
            'KALIMANTAN SELATAN' => 'KALSEL',
            'SULAWESI SELATAN' => 'SULSEL',
            'SULAWESI UTARA' => 'SULUT',
            'PAPUA' => 'PAP',
        ];

        $countryAliases = [
            'INDONESIA' => 'ID',
            'SINGAPORE' => 'SG',
            'MALAYSIA' => 'MY',
            'THAILAND' => 'TH',
            'CHINA' => 'CN',
            'JAPAN' => 'JP',
            'AUSTRALIA' => 'AU',
            'UNITED STATES' => 'US',
            'UNITED KINGDOM' => 'UK',
        ];

        if ($country === 'INDONESIA' && $province !== '') {
            return $provinceAliases[$province]
                ?? $this->makeAbbreviation($province);
        }

        if ($country !== '') {
            return $countryAliases[$country]
                ?? $this->makeAbbreviation($country);
        }

        return $this->makeAbbreviation($city);
    }

    /**
     * Membuat kode lokasi unik.
     */
    private function generateLocationCode($data, $id = null)
    {
        $location = (object) $data;

        $nameCode = $this->makeAbbreviation(
            $location->name ?? 'LOCATION'
        );

        $scope = strtolower((string) ($location->scope ?? 'national'));

        $scopeCode = in_array($scope, ['international', 'i'])
            ? 'I'
            : 'N';

        $regionCode = $this->makeRegionCode($location);

        $baseCode = $nameCode . '-' . $scopeCode . '-' . $regionCode;

        $code = $baseCode;
        $number = 2;

        while (
            DB::table('locations')
                ->where('code', $code)
                ->when($id, function ($query) use ($id) {
                    $query->where('id', '!=', $id);
                })
                ->exists()
        ) {
            $code = $baseCode . '-' . $number;
            $number++;
        }

        return $code;
    }

    public function index()
    {
        $columns = Schema::getColumnListing('locations');

        $locations = DB::table('locations')
            ->orderByDesc('id')
            ->paginate(10);

        return view('locations.index', compact(
            'locations',
            'columns'
        ));
    }

    public function create()
    {
        $fields = $this->fields();

        return view('locations.create', compact('fields'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->validationRules());

        $columns = Schema::getColumnListing('locations');

        // Normalisasi pilihan cakupan.
        if (in_array('scope', $columns)) {
            $data['scope'] = $request->input('scope', 'National');
        }

        // Normalisasi tipe lokasi.
        if (in_array('type', $columns)) {
            $data['type'] = $request->input('type', 'Port');
        }

        // Kode selalu dibuat oleh sistem.
        if (in_array('code', $columns)) {
            $data['code'] = $this->generateLocationCode($data);
        }

        if (in_array('created_at', $columns)) {
            $data['created_at'] = now();
        }

        if (in_array('updated_at', $columns)) {
            $data['updated_at'] = now();
        }

        DB::table('locations')->insert($data);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $location = DB::table('locations')
            ->where('id', $id)
            ->first();

        abort_if(!$location, 404);

        $fields = $this->fields();

        return view('locations.edit', compact(
            'location',
            'fields'
        ));
    }

    public function update(Request $request, $id)
    {
        $location = DB::table('locations')
            ->where('id', $id)
            ->first();

        abort_if(!$location, 404);

        $data = $request->validate($this->validationRules());

        $columns = Schema::getColumnListing('locations');

        if (in_array('scope', $columns)) {
            $data['scope'] = $request->input(
                'scope',
                $location->scope ?? 'National'
            );
        }

        if (in_array('type', $columns)) {
            $data['type'] = $request->input(
                'type',
                $location->type ?? 'Port'
            );
        }

        // Buat ulang kode jika nama, wilayah, atau cakupan berubah.
        if (in_array('code', $columns)) {
            $data['code'] = $this->generateLocationCode(
                $data,
                $id
            );
        }

        if (in_array('updated_at', $columns)) {
            $data['updated_at'] = now();
        }

        DB::table('locations')
            ->where('id', $id)
            ->update($data);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi berhasil di updated.');
    }

    public function destroy($id)
    {
        try {
            DB::table('locations')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('locations.index')
                ->with('success', 'Lokasi berhasil dihapus.');

        } catch (QueryException $e) {
            return redirect()
                ->route('locations.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih digunakan oleh data Shipments.');
        }
    }
}
