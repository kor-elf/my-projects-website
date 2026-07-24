@section('meta_title', __('admin-sections.Projects'))
@section('h1', __('admin-sections.Projects'))
@section('breadcrumbs', Breadcrumbs::render('admin.projects.edit', $project))
<x-admin.layout>
    @include('admin.projects._top')
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    <h3 id="category" class="mb-4">{{ __('admin-sections.Project') . ': ' . $project->name }}</h3>
                    <form method="post" action="{{ route('admin.projects.update', $project) }}">
                        @method('PUT')
                        @include('admin.projects._from')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>
