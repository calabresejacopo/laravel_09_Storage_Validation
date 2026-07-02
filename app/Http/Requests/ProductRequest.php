<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=> 'required | min:3',
            'description'=> 'required | min:10',
            'price'=> 'required',

        ];
    }

    public function messages(){
        return[
            'name.required' => 'Non hai inserito il nome del prodotto',
            'name.min' => 'Il nome deve avere almeno :min caratteri',
            'description.required' => 'Non hai inserito la descrizione del prodotto',
            'description.min' => 'La descrizione deve avere almeno :min caratteri',
            'price.required' => 'Non hai inserito il prezzo del prodotto',
        ];
    }
}
