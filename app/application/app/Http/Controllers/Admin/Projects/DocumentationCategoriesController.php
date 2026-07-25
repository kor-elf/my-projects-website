<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin\Projects;

use App\Dto\QuerySettingsDto;
use App\Http\Controllers\Admin\Controller;
use App\Http\Requests\Admin\Projects\DocumentationCategories\CreateRequest;
use App\Http\Requests\Admin\Projects\DocumentationCategories\IndexRequest;
use App\Http\Requests\Admin\Projects\DocumentationCategories\StoreUpdateRequest;
use App\Services\Admin\Project\DocumentationCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class DocumentationCategoriesController extends Controller
{
    public function __construct(
        private readonly DocumentationCategoryService $documentationCategoryService,
    ) {
        parent::__construct();
    }

    public function index(int $projectId, int $versionId, IndexRequest $request): View
    {
        $user = $request->user();
        $data = $request->getDto();
        $querySettingsDto = new QuerySettingsDto(
            limit: 20,
            page: $data->getPage(),
            queryWith: []
        );

        $result = $this->documentationCategoryService->index($projectId, $versionId, $data->getDocumentationCategory(), $querySettingsDto, $user);
        if ($result->isError()) {
            $this->errors($result);
        }

        return view('admin/projects/documentation-versions/documentation-categories/index', $result->getData());
    }

    public function create(int $projectId, int $versionId, CreateRequest $request): View
    {
        $parentId = null;
        if ($request->has('category')) {
            $parentId = (int) $request->input('category');
        }

        $user = $request->user();
        $result = $this->documentationCategoryService->create($projectId, $versionId, $user, $parentId);
        if ($result->isError()) {
            $this->errors($result);
        }

        return view('admin/projects/documentation-versions/documentation-categories/create', $result->getData());
    }

    public function edit(int $projectId, int $versionId, int $id, Request $request): View
    {
        $user = $request->user();
        $result = $this->documentationCategoryService->edit($projectId, $versionId, $id, $user);
        if ($result->isError()) {
            $this->errors($result);
        }

        return view('admin/projects/documentation-versions/documentation-categories/edit', $result->getData());
    }

    public function store(int $projectId, int $versionId, StoreUpdateRequest $request): RedirectResponse
    {
        $data = $request->getDto();
        $user = $request->user();
        $result = $this->documentationCategoryService->store($projectId, $versionId, $data, $user);
        if ($result->isError()) {
            return redirect()->back()->withInput()->withErrors($result->getErrorsOrMessage());
        }

        return redirect()->route('admin.projects.documentation-versions.categories.edit', [
            'project' => $projectId,
            'version' => $versionId,
            'category' => $result->getModel()->id,
        ])->withSuccess($result->getMessage());
    }

    public function update(int $projectId, int $versionId, int $id, StoreUpdateRequest $request): RedirectResponse
    {
        $data = $request->getDto();
        $user = $request->user();
        $result = $this->documentationCategoryService->update($projectId, $versionId, $id, $data, $user);
        if ($result->isError()) {
            return redirect()->back()->withInput()->withErrors($result->getErrorsOrMessage());
        }

        return redirect()->route('admin.projects.documentation-versions.categories.edit', [
            'project' => $projectId,
            'version' => $versionId,
            'category' => $result->getModel()->id,
        ])->withSuccess($result->getMessage());
    }

    public function destroy(int $projectId, int $versionId, int $id, Request $request): RedirectResponse
    {
        $user = $request->user();
        $result = $this->documentationCategoryService->destroy($projectId, $versionId, $id, $user);
        if ($result->isError()) {
            return redirect()->back()->withInput()->withErrors($result->getErrorsOrMessage());
        }

        return redirect()->route('admin.projects.documentation-versions.categories.index', [
            'project' => $projectId,
            'version' => $versionId,
        ])->withSuccess($result->getMessage());
    }
}
