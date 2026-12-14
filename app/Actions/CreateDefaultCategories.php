<?php

namespace App\Actions;

use App\Enums\CategoryType;
use App\Enums\SystemCode;
use App\Models\User;

/** Crée les 12 catégories par défaut d'un nouvel utilisateur (US-011, EF-C02). */
class CreateDefaultCategories
{
    // Noms, icônes et couleurs repris du front (default-categories.ts) : [code, nom, couleur, icône, type].
    private const DEFAULTS = [
        [SystemCode::Salary, 'Salaire', 'category-1', 'banknote', CategoryType::Income],
        [SystemCode::Food, 'Alimentation', 'category-2', 'utensils', CategoryType::Expense],
        [SystemCode::Leisure, 'Loisirs', 'category-3', 'gamepad-2', CategoryType::Expense],
        [SystemCode::Health, 'Santé', 'category-4', 'heart-pulse', CategoryType::Expense],
        [SystemCode::Clothing, 'Vêtements', 'category-5', 'shirt', CategoryType::Expense],
        [SystemCode::OtherIncome, 'Autre revenu', 'category-6', 'gift', CategoryType::Income],
        [SystemCode::Transport, 'Transport', 'category-7', 'car', CategoryType::Expense],
        [SystemCode::Taxes, 'Impôts', 'category-8', 'landmark', CategoryType::Expense],
        [SystemCode::Housing, 'Logement', 'category-9', 'home', CategoryType::Expense],
        [SystemCode::Subscriptions, 'Abonnements', 'category-10', 'repeat', CategoryType::Expense],
        [SystemCode::Bonus, 'Prime', 'category-11', 'trending-up', CategoryType::Income],
        [SystemCode::Misc, 'Divers', 'category-12', 'more-horizontal', CategoryType::Expense],
    ];

    public function __invoke(User $user): void
    {
        foreach (self::DEFAULTS as [$code, $name, $color, $icon, $type]) {
            $user->categories()->create([
                'system_code' => $code,
                'name' => $name,
                'color' => $color,
                'icon' => $icon,
                'type' => $type,
            ]);
        }
    }
}
