<?php

namespace App\Support;

class SalesFamilyClassifier
{
    public const LABELS = [
        'nourriture'           => 'Nourriture (Cuisine)',
        'glaces'               => 'Glaces',
        'boissons_alcoolisees' => 'Boissons alcoolisées',
        'boissons_sucrees'     => 'Boissons sucrées',
        'boissons_autres'      => 'Boissons autres (Eau, Thé, Café)',
    ];

    public static function classify($item): string
    {
        $cat = $item->product?->category;
        $catName = mb_strtolower(trim((string) ($cat?->name ?? '')), 'UTF-8');
        $dest = mb_strtolower(trim((string) ($cat?->destination ?? '')), 'UTF-8');
        $prodName = mb_strtolower(trim((string) ($item->product?->name ?? $item->notes ?? '')), 'UTF-8');

        // 1. Catégories explicites pour les 3 familles de boissons
        if (str_contains($catName, 'alcool') || str_contains($catName, 'biere') || str_contains($catName, 'bière') || str_contains($catName, 'vin')) {
            return 'boissons_alcoolisees';
        }
        if (str_contains($catName, 'sucr') || str_contains($catName, 'soda') || str_contains($catName, 'jus')) {
            return 'boissons_sucrees';
        }
        if (str_contains($catName, 'boisson') && (str_contains($catName, 'autre') || str_contains($catName, 'eau') || str_contains($catName, 'the') || str_contains($catName, 'thé') || str_contains($catName, 'cafe') || str_contains($catName, 'café'))) {
            return 'boissons_autres';
        }

        // 2. Détection des boissons (catégorie BOISSONS ou mots-clés produits)
        $alcoholKeywords = ['desperados', 'heineken', 'biere', 'bière', 'vin ', 'vin rouge', 'vin blanc', 'whisky', 'vodka', 'gin', 'rhum', 'champagne', 'smirnoff', 'guinness', 'castel', 'flag', 'beaufort', 'chill', 'savana', 'cocktail', 'martini', 'baileys', 'ricard', 'pastis', 'tequila', 'hennessy', 'jack', 'moet', 'leffe', 'corona', '33 export', 'dopel', 'beninoise', 'béninoise', 'ekuo', 'alcool'];
        $otherDrinkKeywords = ['eau', 'possotome', 'possotomè', 'awa', 'kirene', 'kirène', 'fifa', 'perrier', 'badoit', 'evian', 'volvic', 'the ', 'thé', 'cafe', 'café', 'expresso', 'cappuccino', 'latte', 'infusion', 'tisane', 'lipton', 'nescafe', 'nescafé', 'chocolat chaud'];
        $sweetDrinkKeywords = ['coca', 'sprite', 'fanta', 'youki', 'malta', 'jus', 'bissap', 'gingembre', 'red bull', 'redbull', 'schweppes', 'tonic', 'orangina', 'limonade', 'smoothie', 'milkshake', 'pepsi', 'mirinda', '7up', 'pamplemousse', 'sucr'];

        foreach ($alcoholKeywords as $kw) {
            if (str_contains($prodName, $kw)) {
                return 'boissons_alcoolisees';
            }
        }
        foreach ($otherDrinkKeywords as $kw) {
            if (str_contains($prodName, $kw)) {
                return 'boissons_autres';
            }
        }
        foreach ($sweetDrinkKeywords as $kw) {
            if (str_contains($prodName, $kw)) {
                return 'boissons_sucrees';
            }
        }

        if (str_contains($catName, 'boisson') || str_contains($catName, 'drink')) {
            return 'boissons_sucrees';
        }

        // 3. Glaces vs Nourriture (Cuisine)
        if ($dest === 'bar' || str_contains($catName, 'glace') || str_contains($catName, 'glacier')) {
            return 'glaces';
        }

        return 'nourriture';
    }
}
