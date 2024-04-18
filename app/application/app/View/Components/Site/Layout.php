<?php declare(strict_types=1);

namespace app\View\Components\Site;

use App\Enums\StorageType;
use App\Models\Project;
use App\Models\ProjectLanguage;
use Illuminate\View\Component;
use Illuminate\View\View;

final class Layout extends Component
{
    public function __construct(
        private readonly Project $project,
        private readonly ProjectLanguage $language,
    ) { }

    public function render(): View
    {
        return view('layout.site', [
            'project'  => $this->project,
            'logo'     => $this->project->getStorageOne(StorageType::Logo),
            'language' => $this->language,
        ]);
    }
}
