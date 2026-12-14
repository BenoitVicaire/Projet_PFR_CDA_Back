<?php

namespace App\Enums;

/** Identifie les 12 catégories par défaut, même après renommage (EF-C02). */
enum SystemCode: string
{
    case Salary = 'SALARY';
    case Bonus = 'BONUS';
    case OtherIncome = 'OTHER_INCOME';
    case Food = 'FOOD';
    case Housing = 'HOUSING';
    case Transport = 'TRANSPORT';
    case Leisure = 'LEISURE';
    case Health = 'HEALTH';
    case Taxes = 'TAXES';
    case Subscriptions = 'SUBSCRIPTIONS';
    case Clothing = 'CLOTHING';
    case Misc = 'MISC';
}
