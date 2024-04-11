<?php declare(strict_types=1);

namespace App\Http\Requests\Admin\Projects;

use App\Contracts\FormRequestDto;
use App\Dto\Builder\Project;
use App\Dto\Service\Admin\Project\Index;
use Illuminate\Foundation\Http\FormRequest;

final class IndexRequest extends FormRequest implements FormRequestDto
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $this->redirect = route('admin.projects.index');
        return [
            'page' => ['nullable', 'numeric', 'min:1']
        ];
    }

    public function getDto(): Index
    {
        return new Index(
            projectBuilderDto: new Project(),
            page: (int) $this->input('page', 1)
        );
    }
}
