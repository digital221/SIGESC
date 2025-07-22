<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCardTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->can('edit_templates') || auth()->user()->hasRole(['admin', 'supervisor']));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $templateId = $this->route('card_template') ? $this->route('card_template')->id : null;
        
        return [
            'name' => 'sometimes|required|string|max:255|unique:card_templates,name,' . $templateId,
            'description' => 'nullable|string|max:1000',
            'template_type' => 'sometimes|required|in:consular,diplomatic,service',
            'front_template' => 'nullable|file|mimes:png,jpg,jpeg,svg,pdf|max:2048', // 2MB max
            'back_template' => 'nullable|file|mimes:png,jpg,jpeg,svg,pdf|max:2048', // 2MB max
            'styles' => 'nullable|json',
            'dimensions' => 'nullable|json',
            'colors' => 'nullable|json',
            'fonts' => 'nullable|json',
            'security_features' => 'nullable|json',
            'is_active' => 'sometimes|boolean',
            'version' => 'nullable|string|max:50'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du template est obligatoire.',
            'name.unique' => 'Un template avec ce nom existe déjà.',
            'template_type.required' => 'Le type de template est obligatoire.',
            'template_type.in' => 'Le type de template doit être : consulaire, diplomatique ou service.',
            'front_template.file' => 'Le fichier du recto doit être un fichier valide.',
            'front_template.mimes' => 'Le fichier du recto doit être au format : PNG, JPG, JPEG, SVG ou PDF.',
            'front_template.max' => 'La taille du fichier recto ne doit pas dépasser 2MB.',
            'back_template.file' => 'Le fichier du verso doit être un fichier valide.',
            'back_template.mimes' => 'Le fichier du verso doit être au format : PNG, JPG, JPEG, SVG ou PDF.',
            'back_template.max' => 'La taille du fichier verso ne doit pas dépasser 2MB.',
            'styles.json' => 'Les styles doivent être au format JSON valide.',
            'dimensions.json' => 'Les dimensions doivent être au format JSON valide.',
            'colors.json' => 'Les couleurs doivent être au format JSON valide.',
            'fonts.json' => 'Les polices doivent être au format JSON valide.',
            'security_features.json' => 'Les fonctionnalités de sécurité doivent être au format JSON valide.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nom du template',
            'description' => 'description',
            'template_type' => 'type de template',
            'front_template' => 'fichier recto',
            'back_template' => 'fichier verso',
            'is_active' => 'statut actif'
        ];
    }
}
