<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MeasurementUnitRequest extends FormRequest
{
    public function rules(): array
    {
        $unit = $this->route('unit');

        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('measurement_units')->ignore($unit)],
            'abbreviation' => ['required', 'string', 'max:15', Rule::unique('measurement_units')->ignore($unit)],
        ];
    }
}
