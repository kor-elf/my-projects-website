<?php declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Enums\Site\ProjectSection;
use App\Services\Site\ProjectService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ProjectsController extends Controller
{
    public function __construct(
        private readonly ProjectService $projectService,
    ) { }

    public function index(Request $request, ?string $language = null): View
    {
        $user = $request->user();

        if (\is_null($request->project)) {
            if (!\is_null($language)) {
                abort(404);
            }

            $with = ['storage'];
            $result = $this->projectService->getProjects($user, $with);
            if ($result->isError()) {
                $this->errors($result);
            }

            return \view('site.projects.index', $result->getData());
        }

        $result = $this->projectService->getAboutByProject($request->project, $language, $request->user());
        if ($result->isError()) {
            $this->errors($result);
        }
        if ($result->isTranslation()) {
            return $this->viewPageWithoutTranslation($result);
        }

        return \view('site.projects.about', $result->getData());
    }
}
