<?php declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Services\Site\ProjectService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ProjectsController extends Controller
{
    public function __construct(
        private readonly ProjectService $projectService,
    ) { }

    public function index(Request $request): View
    {
        $user    = $request->user();
        $project = $request->attributes->get('project');

        if (\is_null($project)) {
            $with = ['storage'];
            $result = $this->projectService->getProjects($user, $with);
            if ($result->isError()) {
                $this->errors($result);
            }

            return \view('site.projects.index', $result->getData());
        }

        $websiteTranslations = $request->attributes->get('websiteTranslations');
        $result = $this->projectService->getAboutByProject($project, $websiteTranslations, $user);
        if ($result->isError()) {
            $this->errors($result);
        }
        if ($result->isTranslation()) {
            return $this->viewPageWithoutTranslation($result);
        }

        return \view('site.projects.about', $result->getData());
    }
}
