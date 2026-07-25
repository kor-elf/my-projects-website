@section('meta_title', __('admin-sections.User group'))
@section('h1', __('admin-sections.User group'))
@section('breadcrumbs', Breadcrumbs::render('admin.roles.create'))
<x-admin.layout>
    @include('admin.roles._top')
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    <form method="post" action="{{ route('admin.roles.store') }}">
                        @include('admin.roles._from')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>
