<?php declare(strict_types=1);

namespace App\View\Components\Volt\Forms;

use Illuminate\Support\Str;
use Illuminate\View\View;

final class Input extends Form
{
    public function __construct(
        private readonly string $title,
        private readonly string $name,
        private readonly string $type = 'text',
        private readonly ?string $value = '',
        private readonly ?string $example = null,
        private readonly ?string $allowedCharacters = null,
    ) { }

    protected function getName(): string
    {
        return $this->name;
    }

    private function getTitle(): string
    {
        return Str::ucfirst($this->title);
    }

    private function getType(): string
    {
        return $this->type;
    }

    private function getValue(): string
    {
        return (string) old($this->getRequestName(), $this->value);
    }

    private function getExample(): ?string
    {
        return $this->example;
    }

    public function getAllowedCharacters(): ?string
    {
        return $this->allowedCharacters;
    }

    /**
     * @inheritDoc
     */
    public function render(): View
    {
        return view('components.volt.forms.input', [
            'title' => $this->getTitle(),
            'name' => $this->getName(),
            'requestName' => $this->getRequestName(),
            'type' => $this->getType(),
            'value' => $this->getValue(),
            'example' => $this->getExample(),
            'allowedCharacters' => $this->getAllowedCharacters(),
        ]);
    }
}
