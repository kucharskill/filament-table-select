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

test('table selection action exists', function () {
    $selection = TestAction::make('tableSelectionAction')->schemaComponent('products');
    livewire(TestLivewireComponent::class)
        ->assertActionExists($selection)
        ->assertActionDoesNotExist(TestAction::make('selectionConfirmationAction')->schemaComponent('products'))
        ->assertActionDoesNotExist(TestAction::make('selectionModalCreateOptionAction')->schemaComponent('products'))
        ->mountAction($selection)
        ->assertActionMounted($selection);
});

it('can modify selection action', function () {
    livewire(TestLivewireComponent::class, [
        'configureTableSelectComponentUsing' => fn (TableSelect $tableSelect) => $tableSelect
            ->selectionAction(
                fn (Action $action) => $action
                    ->label('Custom Label')
                    ->icon('heroicon-o-user')
            ),
    ])
        ->assertActionHasLabel(TestAction::make('tableSelectionAction')->schemaComponent('products'), 'Custom Label')
        ->assertActionHasIcon(TestAction::make('tableSelectionAction')->schemaComponent('products'), 'heroicon-o-user');
});
