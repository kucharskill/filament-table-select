<?php

declare(strict_types=1);

namespace Dvarilek\FilamentTableSelect\Support;

use Closure;
use Illuminate\Support\Facades\Crypt;
use Laravel\SerializableClosure\SerializableClosure;
use Livewire\Mechanisms\HandleComponents\Synthesizers\Synth;

/**
 * Adapted from dvarilek/livewire-closure-synthesizer v1.1.0.
 *
 * @see https://github.com/dvarilek/livewire-closure-synthesizer
 */
final class ClosureSynth extends Synth
{
    public static string $key = 'filament-table-select-closure';

    public static function match(mixed $target): bool
    {
        return $target instanceof Closure;
    }

    public function dehydrate(Closure $target): array
    {
        return [Crypt::encryptString(serialize(new SerializableClosure($target))), []];
    }

    public function hydrate(string $target): Closure
    {
        return unserialize(Crypt::decryptString($target))->getClosure();
    }
}
