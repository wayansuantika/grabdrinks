<?php

namespace App\Console\Commands;

use App\Models\Recipe;
use App\Services\Offers\OfferResolver;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('grabdrinks:audit-chips')]
#[Description('List buyable recipe lines on published recipes that have no Buy chip (AC-1).')]
class AuditChips extends Command
{
    public function handle(OfferResolver $resolver): int
    {
        $missing = [];
        foreach (Recipe::published()->with('lines.ingredient')->get() as $recipe) {
            $resolved = $resolver->forRecipe($recipe);
            foreach ($recipe->lines as $line) {
                if ($line->ingredient?->is_buyable && ! ($resolved[$line->id] ?? null)) {
                    $missing[] = [$recipe->slug, $line->ingredient->name];
                }
            }
        }

        if (! $missing) {
            $this->info('Every buyable line on every published recipe has a Buy chip.');

            return self::SUCCESS;
        }
        $this->table(['Recipe', 'Ingredient without an in-stock offer'], $missing);
        $this->warn(count($missing).' buyable lines have no Buy chip.');

        return self::FAILURE;
    }
}
