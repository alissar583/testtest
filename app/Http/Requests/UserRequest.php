<?php

namespace App\Http\Requests;

use App\Rules\SyrianPhoneRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $reules = [
            "name" => ["required", "string", "min:6", "max:32"],
            "password" => ["required", "string", "min:8", "max:32"],
            "birthday" => ["required", "date", "after:1900-01-01"],
            "avater_path" => ["nullable", "url"],
            "phone" => ["required", "string", new SyrianPhoneRule],
        ];
        if ($this->method() === "POST") {
            $reules["email"] = ["required", "unique:users,email", "email"];
        } elseif ($this->method() === "PUT") {
            $reules["email"] = ["required", "unique:users,email," . $this->route()->id, "email"];
        }
        return $reules;
    }
}
