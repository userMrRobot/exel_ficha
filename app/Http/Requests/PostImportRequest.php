<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class PostImportRequest extends FormRequest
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
            // проверка расширения файла, mime типы не работают
        $fileEnd = $this->file->getClientOriginalExtension();
        if(!in_array($fileEnd, ['xlsx'])) {
            //выбрасывает туже ошибку что при неправльной валидации
            throw ValidationException::withMessages(["Файл неправильного расширения, выбрано расширение $fileEnd "]);
        }

        return [
            'type' => 'required|integer|in:1,2',
            'file' => 'required|file'

        ];
    }

    public function messages()
    {
        return [
            'file.required' => 'Файл должен быть выбран',
            'file.mimes' => 'Неверный формат файла',
            'type.required' => 'Неверный формат Типа',
            'type.integer' => 'Тип должен быть числом',
            'type.in:1,2' => 'Тип должен быть числом 1 или 2',

        ];
    }
}
