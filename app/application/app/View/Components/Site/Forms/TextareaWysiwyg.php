<?php declare(strict_types=1);

namespace App\View\Components\Site\Forms;

use App\Services\WebsiteTranslations;
use Illuminate\Support\Str;
use Illuminate\View\View;

final class TextareaWysiwyg extends Form
{
    public function __construct(
        private readonly WebsiteTranslations $websiteTranslations,
        private readonly string $title,
        private readonly string $name,
        private readonly ?string $value = '',
    ) { }

    protected function getName(): string
    {
        return $this->name;
    }

    private function getTitle(): string
    {
        return Str::ucfirst($this->title);
    }

    private function getValue(): string
    {
        return (string) old($this->getRequestName(), $this->value);
    }

    private function getWebsiteTranslations(): WebsiteTranslations
    {
        return $this->websiteTranslations;
    }

    /**
     * @inheritDoc
     */
    public function render(): View
    {
        $tinymceLicenseKey = config('tinymce.license_key');

        return view('components.site.forms.textarea-wysiwyg', [
            'websiteTranslations' => $this->getWebsiteTranslations(),
            'tinymceLicenseKey' => $tinymceLicenseKey,
            'title' => $this->getTitle(),
            'name' => $this->getName(),
            'requestName' => $this->getRequestName(),
            'value' => $this->getValue(),
        ]);
    }
}
