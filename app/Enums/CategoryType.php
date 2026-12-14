<?php

namespace App\Enums;

/** Sens des opérations d'une catégorie (H-MCD-01). Valeurs identiques à celles du front. */
enum CategoryType: string
{
    case Income = 'income';
    case Expense = 'expense';
}
