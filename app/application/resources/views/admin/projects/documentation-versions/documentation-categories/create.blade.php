@section('meta_title', __('admin-sections.Categories'))
@section('h1')
    {{ __('admin-sections.Project') . ': ' . $project->name . ' (' . $version->title . ')' }}
@endsection
@if(!empty($categoryPath))
    @section('breadcrumbs', Breadcrumbs::render('admin.projects.documentation-versions.category-path.categories.create', $project, $version, $categoryPath))
@else
    @section('breadcrumbs', Breadcrumbs::render('admin.projects.documentation-versions.categories.create', $project, $version))
@endif
<x-admin.layout>
    @include('admin.projects.documentation-versions.documentation-categories._top')
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    <h3 id="category" class="mb-4">{{ __('admin-sections.Categories') }}</h3>
                    <form method="post" action="{{ route('admin.projects.documentation-versions.categories.store', ['project' => $project->id, 'version' => $version->id]) }}">
                        @include('admin.projects.documentation-versions.documentation-categories._from')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>
