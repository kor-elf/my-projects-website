<?php declare(strict_types=1);

namespace App\Enums\Site;

use App\Models\Project;
use App\Models\ProjectLanguage;

enum ProjectSection
{
    case Home;
    case Feedback;
    case FeedbackSend;

    public function url(Project $project, ?ProjectLanguage $language = null): string
    {
        $parameters = [];
        $prefixProject = '';
        if ($project->http_host === null) {
            $prefixProject = 'project.';
            $parameters['project'] = $project->code;
        }

        $prefixLanguage = '';
        if ($language?->is_default === false) {
            $parameters['language'] = $language->code;
            $prefixLanguage = '-language';
        }

        $route = match ($this) {
            self::Home => \route($prefixProject . 'home' . $prefixLanguage, $parameters, false),

            self::Feedback => \route($prefixProject . 'feedback' . $prefixLanguage, $parameters, false),
            self::FeedbackSend => \route($prefixProject . 'feedback.send' . $prefixLanguage, $parameters, false),
        };

        return $project->http_host . $route;
    }
}
