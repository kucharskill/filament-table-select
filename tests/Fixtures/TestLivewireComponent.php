<?php

declare(strict_types=1);

namespace Dvarilek\FilamentTableSelect\Tests\Fixtures;

use Closure;
use Dvarilek\FilamentTableSelect\Components\Form\TableSelect;
use Dvarilek\FilamentTableSelect\Tests\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;

class TestLivewireComponent extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public $data;

    public ?Closure $configureTableSelectComponentUsing = null;

    public static function make(): static
    {
        return new static;
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $form): Schema
    {
        $tableSelect = TableSelect::make('products')
            ->relationship('products', 'name');

        if ($this->configureTableSelectComponentUsing) {
            $tableSelect = ($this->configureTableSelectComponentUsing)($tableSelect);
        }

        return $form
            ->model(Order::query()->first())
            ->statePath('data')
            ->schema([
                $tableSelect,
            ]);
    }

    public function getFormComponentAction(string $actionName): ?Action
    {
        foreach ($this->getCachedSchemas() as $form) {
            $component = $form->getComponent('products');

            if ($component && ($action = $component->getAction($actionName))) {
                return $action;
            }
        }

        return null;
    }

    public function data($data): static
    {
        $this->data = $data;

        return $this;
    }

    public function getData()
    {
        return $this->data;
    }

    public function render(): string
    {
        return <<<'HTML'
            <div>
                {{ $this->form }}
                <x-filament-actions::modals />
            </div>
        HTML;
    }
}
