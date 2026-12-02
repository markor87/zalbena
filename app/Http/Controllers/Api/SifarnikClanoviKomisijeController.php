<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SifarnikClanoviKomisije;

class SifarnikClanoviKomisijeController extends Controller
{
    private const SERBIAN_AZBUKA = [
        'а', 'б', 'в', 'г', 'д', 'ђ', 'е', 'ж', 'з', 'и',
        'ј', 'к', 'л', 'љ', 'м', 'н', 'њ', 'о', 'п', 'р',
        'с', 'т', 'ћ', 'у', 'ф', 'х', 'ц', 'ч', 'џ', 'ш',
    ];

    /**
     * Display a listing of the resource sorted by Serbian Cyrillic alphabetical order (ime, then prezime).
     */
    public function index()
    {
        $orderMap = array_flip(self::SERBIAN_AZBUKA);

        $clanovi = SifarnikClanoviKomisije::all()
            ->sort(function ($a, $b) use ($orderMap) {
                $cmpIme = $this->compareAzbuka($a->ime ?? '', $b->ime ?? '', $orderMap);
                if ($cmpIme !== 0) {
                    return $cmpIme;
                }

                return $this->compareAzbuka($a->prezime ?? '', $b->prezime ?? '', $orderMap);
            })
            ->values();

        return response()->json($clanovi);
    }

    private function compareAzbuka(string $first, string $second, array $orderMap): int
    {
        $aChars = preg_split('//u', mb_strtolower(trim($first), 'UTF-8'), -1, PREG_SPLIT_NO_EMPTY);
        $bChars = preg_split('//u', mb_strtolower(trim($second), 'UTF-8'), -1, PREG_SPLIT_NO_EMPTY);

        $len = min(count($aChars), count($bChars));

        for ($i = 0; $i < $len; $i++) {
            $aChar = $aChars[$i];
            $bChar = $bChars[$i];

            if ($aChar === $bChar) {
                continue;
            }

            $aRank = $orderMap[$aChar] ?? null;
            $bRank = $orderMap[$bChar] ?? null;

            if ($aRank !== null && $bRank !== null) {
                return $aRank <=> $bRank;
            }

            return strcmp($aChar, $bChar);
        }

        return count($aChars) <=> count($bChars);
    }
}
