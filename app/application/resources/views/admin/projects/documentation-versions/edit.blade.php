@section('meta_title', __('admin-sections.Documentation version'))
@section('h1', __('admin-sections.Project') . ': ' . $project->name)
@section('breadcrumbs', Breadcrumbs::render('admin.projects.documentation-versions.edit', $project, $version))
<x-admin.layout>
    @include('admin.projects.documentation-versions._top')
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    <h3 id="category" class="mb-4">{{ __('admin-sections.Documentation version') }}</h3>
                    <form method="post" action="{{ route('admin.projects.documentation-versions.update', ['project' => $project->id, 'documentation_version' => $version->id]) }}">
                        @method('PUT')
                        @include('admin.projects.documentation-versions._from')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>
