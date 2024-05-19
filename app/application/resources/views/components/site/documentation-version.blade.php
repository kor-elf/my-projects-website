@if($version->status === \App\Enums\DocumentationVersionStatus::NotSupported)
    <div class="alert-version version-status-not-supported">
        {{ $websiteTranslations->translate('site.alert-status-not-supported') }}
    </div>
@endif
@if($version->status === \App\Enums\DocumentationVersionStatus::FutureVersion)
    <div class="alert-version version-status-future">
        {{ $websiteTranslations->translate('site.alert-status-future') }}
    </div>
@endif
