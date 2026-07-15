<?php declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

final readonly class DocumentationVersion
{
    public function handle(Request $request, \Closure $next): Response
    {
        $project = $request->attributes->get('project');
        $versionSlug = $request->route()?->parameter('version');
        if ($versionSlug === null || $project === null) {
            \abort(Response::HTTP_NOT_FOUND);
        }

        $seconds = 3600;
        $version = Cache::remember(self::class . $project->id . '-' . $versionSlug, $seconds, function () use ($project, $versionSlug) {
            return $project->documentationVersions()->where('slug', $versionSlug)->first() ?? false;
        });
        if ($version === false) {
            \abort(Response::HTTP_NOT_FOUND);
        }

        unset($request->route()->parameters['version']);

        $request->attributes->set('version', $version);

        if (
            $version->is_public === false
            && ( $request->user() === null || $request->user()->cannot('view', $version) )
        ) {
            \abort(Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
