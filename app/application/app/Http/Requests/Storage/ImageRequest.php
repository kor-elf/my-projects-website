<?php declare(strict_types=1);

namespace App\Http\Requests\Storage;

use App\Contracts\FormRequestDto;
use App\Dto\Service\Storage\Upload;
use App\Enums\Morph;
use App\Enums\StorageType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

final class ImageRequest extends FormRequest implements FormRequestDto
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $mimes = '';
        if ($this->has('storage_type')) {
            $storageType = StorageType::tryFrom((int) $this->input('storage_type')) ?? [];
            $mimes = implode(',', $storageType->getAcceptMimes());
        }

        return [
            'file' => ['required', 'file', 'mimes:' . $mimes],
            'storage_type' => ['required', 'numeric', new Enum(StorageType::class)],
            'morph' => ['required', 'numeric', new Enum(Morph::class)],
        ];
    }

    public function getDto(): Upload
    {
        return new Upload(
            file:         $this->file('file'),
            storageType:  StorageType::from((int) $this->input('storage_type')),
            morph:        Morph::from((int) $this->input('morph')),
        );
    }
}
