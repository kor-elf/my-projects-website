@section('meta_title', __('admin-sections.Users'))
@section('h1', __('admin-sections.Users'))
@section('breadcrumbs', Breadcrumbs::render('admin.users.create'))
<x-admin.layout>
    @include('admin.users._top')
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    <form method="post" action="{{ route('admin.users.store') }}">
                        @include('admin.users._from')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>
