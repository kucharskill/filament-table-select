<?php

declare(strict_types=1);

use Dvarilek\FilamentTableSelect\Components\Form\TableSelect;
use Dvarilek\FilamentTableSelect\Tests\Fixtures\TestLivewireComponent;
use Dvarilek\FilamentTableSelect\Tests\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\Testing\TestAction;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Order::factory()->create();
});

it('renders inside selection modal', function () {
    livewire(TestLivewireComponent::class, [
        'configureTableSelectComponentUsing' => fn (TableSelect $tableSelect) => $tableSelect
            ->requiresSelectionConfirmation()
            ->selectionConfirmationAction(fn (Action $action) => $action->label('Custom Selection Confirmation Label')),
    ])
        ->assertActionExists(TestAction::make('selectionConfirmationAction')->schemaComponent('products'))
        ->assertSelectionModalContains('Custom Selection Confirmation Label');
});
