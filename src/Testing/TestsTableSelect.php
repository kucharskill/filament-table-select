<?php

namespace Dvarilek\FilamentTableSelect\Testing;

use Closure;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Arr;
use Illuminate\Testing\Assert;
use Livewire\Features\SupportTesting\Testable;

/**
 * @method HasActions instance()
 *
 * @mixin Testable
 */
class TestsTableSelect
{
    public function assertSelectionModalContains(): Closure
    {
        return function (string | array $content, string | array $component = 'products', string | array $name = 'tableSelectionAction', array $data = [], array $arguments = [], string $formName = 'form'): static {
            /** @phpstan-ignore-next-line */
            $this->mountAction(TestAction::make(Arr::last(Arr::wrap($name)))
                ->schemaComponent(implode('.', Arr::wrap($component)), $formName)
                ->arguments($arguments));

            $modal = $this->getMountedActionModalHtml();

            foreach (Arr::wrap($content) as $needle) {
                Assert::assertStringContainsString(
                    $needle,
                    $modal,
                    "Failed asserting that selection modal's content contains [{$needle}]."
                );
            }

            return $this;
        };
    }

    public function assertSelectionModalDoesNotContains(): Closure
    {
        return function (string | array $content, string | array $component = 'products', string | array $name = 'tableSelectionAction', array $data = [], array $arguments = [], string $formName = 'form'): static {
            /** @phpstan-ignore-next-line */
            $this->mountAction(TestAction::make(Arr::last(Arr::wrap($name)))
                ->schemaComponent(implode('.', Arr::wrap($component)), $formName)
                ->arguments($arguments));

            $modal = $this->getMountedActionModalHtml();

            foreach (Arr::wrap($content) as $needle) {
                Assert::assertStringNotContainsString(
                    $needle,
                    $modal,
                    "Failed asserting that selection modal's content does not contain [{$needle}]."
                );
            }

            return $this;
        };
    }
}
