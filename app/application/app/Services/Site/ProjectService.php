<?php declare(strict_types=1);

namespace App\Services\Site;

use App\Models\Project;
use App\Models\User;
use App\Dto\Builder\Project as ProjectBuilderDto;
use App\Repositories\ProjectContentRepository;
use App\Repositories\ProjectLanguageRepository;
use App\Repositories\ProjectLinkRepository;
use App\Repositories\ProjectRepository;
use App\ServiceResults\ServiceResultArray;
use App\ServiceResults\ServiceResultError;
use App\ServiceResults\Site\PagePossibleWithoutTranslation;
use App\Services\Service;

final class ProjectService extends Service
{
    public function __construct(
        private readonly ProjectRepository $projectRepository,
        private readonly ProjectLanguageRepository $projectLanguageRepository,
        private readonly ProjectContentRepository $projectContentRepository,
        private readonly ProjectLinkRepository $projectLinkRepository,
    ) { }

    public function getProjects(?User $user, array $with): ServiceResultError | ServiceResultArray
    {
        $isPublic = null;
        if (\is_null($user) || $user->cannot('viewAny', Project::class)) {
            $isPublic = true;
        }
        $projectBuilderDto = new ProjectBuilderDto(
            isPublic: $isPublic,
        );
        $projects = $this->projectRepository->getProjects($projectBuilderDto, $with);

        return $this->result([
            'projects' => $projects->all(),
        ]);
    }

    public function getAbout(string $projectCode, ?string $languageCode, ?User $user = null): ServiceResultError | PagePossibleWithoutTranslation
    {
        $project = $this->projectRepository->getProjectByCode($projectCode);
        if (\is_null($project)) {
            return $this->errNotFound('Project not found');
        }

        return $this->getAboutByProject($project, $languageCode, $user);
    }

    public function getAboutByProject(Project $project, ?string $languageCode, ?User $user = null): ServiceResultError | PagePossibleWithoutTranslation
    {
        if (
            $project->is_public === false
            && ( $user === null || $user->cannot('view', $project) )
        ) {
            return $this->errFobidden(__('Access is denied'));
        }
        $language = $this->projectLanguageRepository->getProjectLanguageByCodeOrDefault($project, $languageCode);
        if (!$language) {
            return $this->errNotFound(__('Language not found'));
        }

        $data = [
            'project'  => $project,
            'language' => $language,
            'content'  => $this->projectContentRepository->getContentByLanguageId($project->id, $language->id),
            'links'    => $this->projectLinkRepository->getLinksByProject($project, $language->id),
        ];
        return $this->resultSitePage($project, $language, $data, \is_null($data['content']));
    }
}
