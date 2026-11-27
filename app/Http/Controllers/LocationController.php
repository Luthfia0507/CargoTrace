<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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

        if (in_array('created_at', $columns)) {
            $data['created_at'] = now();
        }

        if (in_array('updated_at', $columns)) {
            $data['updated_at'] = now();
        }

        DB::table('locations')->insert($data);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Location successfully added.');
    }

    public function edit($id)
    {
        $location = DB::table('locations')->where('id', $id)->first();

        abort_if(!$location, 404);

        $fields = $this->fields();

        return view('locations.edit', compact(
            'location',
            'fields'
        ));
    }

    public function update(Request $request, $id)
    {
        $location = DB::table('locations')->where('id', $id)->first();

        abort_if(!$location, 404);

        $data = $request->validate($this->validationRules());

        $columns = Schema::getColumnListing('locations');

        if (in_array('updated_at', $columns)) {
            $data['updated_at'] = now();
        }

        DB::table('locations')
            ->where('id', $id)
            ->update($data);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Location successfully updated.');
    }

    public function destroy($id)
    {
        try {
            DB::table('locations')->where('id', $id)->delete();

            return redirect()
                ->route('locations.index')
                ->with('success', 'Location successfully deleted.');

        } catch (QueryException $e) {
            return redirect()
                ->route('locations.index')
                ->with('error', 'Location cannot be deleted because it is being used by shipment records.');
        }
    }
}
