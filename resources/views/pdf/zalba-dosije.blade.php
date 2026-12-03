<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="utf-8">
    <title>Досије жалбе {{ $zalba->prijemni_broj }}</title>
    <style>
        @page {
            margin: 10mm 11mm 10mm 11mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11.5px;
            line-height: 1.38;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #1e3a8a;
            margin-bottom: 13px;
            padding-bottom: 8px;
        }
        .header-table td {
            vertical-align: middle;
            padding: 0 0 8px 0;
        }
        .doc-eyebrow {
            font-size: 9.5px;
            font-weight: bold;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 2px;
        }
        .doc-title {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
            margin: 0;
            line-height: 1.15;
        }
        .doc-subtitle {
            font-size: 12.5px;
            color: #0f172a;
            margin-top: 3px;
        }
        .header-right {
            text-align: right;
            width: 38%;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            border: 1.5px solid #475569;
            background-color: #f1f5f9;
            color: #0f172a;
        }
        .status-resen {
            background-color: #ecfdf5;
            border-color: #059669;
            color: #065f46;
        }
        .status-neresen {
            background-color: #fffbeb;
            border-color: #d97706;
            color: #92400e;
        }
        .status-dopuna {
            background-color: #eff6ff;
            border-color: #2563eb;
            color: #1e40af;
        }
        .print-meta {
            font-size: 9px;
            color: #334155;
            margin-top: 6px;
        }
        .section {
            margin-bottom: 13px;
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #1e3a8a;
            color: #ffffff;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.4px;
            padding: 6px 10px;
            text-transform: uppercase;
        }
        .grid-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1px solid #94a3b8;
            border-top: none;
        }
        .grid-table td {
            border: 1px solid #cbd5e1;
            padding: 7.5px 9px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .field-label {
            display: block;
            font-size: 8.5px;
            font-weight: bold;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.25px;
            margin-bottom: 3px;
        }
        .field-value {
            display: block;
            font-size: 11.5px;
            color: #0f172a;
            font-weight: normal;
        }
        .field-value-strong {
            font-weight: bold;
            color: #000000;
        }
        .field-empty {
            color: #64748b;
        }
        .note-cell {
            background-color: #f8fafc;
        }
        .note-text {
            white-space: pre-line;
            font-size: 11px;
            line-height: 1.4;
            color: #0f172a;
        }
        .footer {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px solid #94a3b8;
            width: 100%;
            border-collapse: collapse;
        }
        .footer td {
            font-size: 9px;
            color: #475569;
            padding: 0;
        }
    </style>
</head>
<body>
@php
    $fmtDate = function ($value): string {
        if (empty($value)) {
            return '-';
        }
        try {
            if ($value instanceof \DateTimeInterface) {
                return $value->format('d.m.Y.');
            }
            return \Carbon\Carbon::parse($value)->format('d.m.Y.');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    };

    $fmtPerson = function ($person): string {
        if (! $person) {
            return '-';
        }
        $name = trim(($person->ime ?? '') . ' ' . ($person->prezime ?? ''));
        return $name !== '' ? $name : '-';
    };

    $cleanText = function ($value): string {
        $text = trim((string) ($value ?? ''));
        if ($text === '' || strcasecmp($text, 'NULL') === 0) {
            return '';
        }
        return $text;
    };

    $podnosilacIme = $zalba->podnosilac
        ? trim($cleanText($zalba->podnosilac->ime_podnosioca_zalbe ?? '') . ' ' . $cleanText($zalba->podnosilac->prezime_podnosioca_zalbe ?? ''))
        : '';
    $podnosilacIme = $podnosilacIme !== '' ? $podnosilacIme : '-';

    $podnosilacJmbg = $cleanText($zalba->podnosilac?->jmbg_podnosioca_zalbe ?? '') ?: '-';
    $institucija = $cleanText($zalba->podnosilac?->institucija_podnosioca_zalbe ?: ($zalba->institucija ?? '')) ?: '-';
    $osnov = $cleanText($zalba->osnovZalbe?->osnov_zalbe ?: ($zalba->getRawOriginal('osnov_zalbe') ?? '')) ?: '-';
    $tipResenja = $cleanText($zalba->tipResenja?->tip_resenja ?? '') ?: '-';
    $tipPresude = $cleanText($zalba->tipPresude?->tip_presude ?? '') ?: '-';
    $brojResenja = $cleanText($zalba->broj_resenja ?? '') ?: '-';
    $brojOdlukeUs = $cleanText($zalba->broj_odluke_us ?? '') ?: '-';
    $brojResenjaPoPresudi = $cleanText($zalba->broj_resenja_zk_po_presudi_us ?? '') ?: '-';
    $napomenaText = $cleanText($zalba->napomena ?? '');
    $tipResenjaNapomena = $cleanText($zalba->tip_resenja_napomena ?? '');

    $statusText = $cleanText($zalba->status_zalbe ?? '');
    $statusLower = mb_strtolower($statusText, 'UTF-8');
    $statusClass = 'status-badge';
    if (str_contains($statusLower, 'допун')) {
        $statusClass .= ' status-dopuna';
    } elseif (str_contains($statusLower, 'нереш')) {
        $statusClass .= ' status-neresen';
    } elseif (str_contains($statusLower, 'реш')) {
        $statusClass .= ' status-resen';
    }

    $naknadaText = ($zalba->naknada !== null && $zalba->naknada !== '')
        ? number_format((float) $zalba->naknada, 2, ',', '.')
        : '-';
@endphp

    <!-- Заглавље документа -->
    <table class="header-table">
        <tr>
            <td>
                <div class="doc-eyebrow">Жалбена комисија Владе</div>
                <div class="doc-title">ДОСИЈЕ ЖАЛБЕ</div>
                <div class="doc-subtitle">Пријемни број: <strong>{{ $zalba->prijemni_broj ?: '-' }}</strong></div>
            </td>
            <td class="header-right">
                @if($statusText !== '')
                    <span class="{{ $statusClass }}">{{ $statusText }}</span>
                @endif
                <div class="print-meta">Датум штампе: {{ now()->format('d.m.Y. H:i') }}</div>
            </td>
        </tr>
    </table>

    <!-- Секција 1: Основни подаци жалбе -->
    <div class="section">
        <div class="section-title">1. Основни подаци жалбе</div>
        <table class="grid-table">
            <tr>
                <td style="width: 34%;">
                    <span class="field-label">Подносилац жалбе</span>
                    <span class="field-value field-value-strong">{{ $podnosilacIme }}</span>
                </td>
                <td style="width: 24%;">
                    <span class="field-label">ЈМБГ подносиоца</span>
                    <span class="field-value {{ $podnosilacJmbg === '-' ? 'field-empty' : '' }}">{{ $podnosilacJmbg }}</span>
                </td>
                <td style="width: 42%;">
                    <span class="field-label">Институција</span>
                    <span class="field-value {{ $institucija === '-' ? 'field-empty' : '' }}">{{ $institucija }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="field-label">Пријемни број</span>
                    <span class="field-value field-value-strong">{{ $zalba->prijemni_broj ?: '-' }}</span>
                </td>
                <td>
                    <span class="field-label">Датум пријема жалбе</span>
                    <span class="field-value">{{ $fmtDate($zalba->datum_prijema_zalbe) }}</span>
                </td>
                <td>
                    <span class="field-label">Број решења</span>
                    <span class="field-value {{ $brojResenja === '-' ? 'field-empty' : '' }}">{{ $brojResenja }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="field-label">Основ жалбе</span>
                    <span class="field-value {{ $osnov === '-' ? 'field-empty' : '' }}">{{ $osnov }}</span>
                </td>
                <td>
                    <span class="field-label">Датум враћања на допуну</span>
                    <span class="field-value {{ empty($zalba->datum_vracanja_na_dopunu) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_vracanja_na_dopunu) }}</span>
                </td>
                <td>
                    <span class="field-label">Рок за допуну</span>
                    <span class="field-value {{ empty($zalba->rok_za_dopunu) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->rok_za_dopunu) }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="field-label">Датум пријема допуне</span>
                    <span class="field-value {{ empty($zalba->datum_prijema_dopune) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_prijema_dopune) }}</span>
                </td>
                <td>
                    <span class="field-label">Датум истицања доношење</span>
                    <span class="field-value {{ empty($zalba->datum_isticanja_donosenje) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_isticanja_donosenje) }}</span>
                </td>
                <td>
                    <span class="field-label">Датум уноса у систем</span>
                    <span class="field-value {{ empty($zalba->datum_unosa) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_unosa) }}</span>
                </td>
            </tr>
            <tr>
                <td colspan="3" class="note-cell">
                    <span class="field-label">Напомена</span>
                    <div class="note-text {{ $napomenaText === '' ? 'field-empty' : '' }}">{{ $napomenaText !== '' ? $napomenaText : 'Нема напомене' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Секција 2: Комисија и решавање -->
    <div class="section">
        <div class="section-title">2. Комисија и решавање</div>
        <table class="grid-table">
            <tr>
                <td style="width: 33.33%;">
                    <span class="field-label">Датум предаје комисији</span>
                    <span class="field-value {{ empty($zalba->datum_predaje_komisiji) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_predaje_komisiji) }}</span>
                </td>
                <td style="width: 33.33%;">
                    <span class="field-label">Датум решавања на ЖК</span>
                    <span class="field-value {{ empty($zalba->datum_resavanja_na_zk) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_resavanja_na_zk) }}</span>
                </td>
                <td style="width: 33.34%;">
                    <span class="field-label">Датум експедиције ДС органу</span>
                    <span class="field-value {{ empty($zalba->datum_ekspedicije_ds_organu) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_ekspedicije_ds_organu) }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="field-label">Известилац са жалбама</span>
                    <span class="field-value {{ !$zalba->izvestilac ? 'field-empty' : '' }}">{{ $fmtPerson($zalba->izvestilac) }}</span>
                </td>
                <td>
                    <span class="field-label">Комисија ЖКВ</span>
                    <span class="field-value {{ !$zalba->komisijaZkv ? 'field-empty' : '' }}">{{ $fmtPerson($zalba->komisijaZkv) }}</span>
                </td>
                <td>
                    <span class="field-label">Типови решења</span>
                    <span class="field-value {{ $tipResenja === '-' ? 'field-empty' : '' }}">{{ $tipResenja }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="field-label">Члан комисије 1</span>
                    <span class="field-value {{ !$zalba->clanKomisije1 ? 'field-empty' : '' }}">{{ $fmtPerson($zalba->clanKomisije1) }}</span>
                </td>
                <td>
                    <span class="field-label">Члан комисије 2</span>
                    <span class="field-value {{ !$zalba->clanKomisije2 ? 'field-empty' : '' }}">{{ $fmtPerson($zalba->clanKomisije2) }}</span>
                </td>
                <td>
                    <span class="field-label">Статус жалбе</span>
                    <span class="field-value {{ $statusText === '' ? 'field-empty' : 'field-value-strong' }}">{{ $statusText !== '' ? $statusText : '-' }}</span>
                </td>
            </tr>
            @if($tipResenjaNapomena !== '')
            <tr>
                <td colspan="3" class="note-cell">
                    <span class="field-label">Напомена уз тип решења</span>
                    <div class="note-text">{{ $tipResenjaNapomena }}</div>
                </td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Секција 3: Тужба упућена Управном суду Србије -->
    <div class="section">
        <div class="section-title">3. Тужба упућена Управном суду Србије</div>
        <table class="grid-table">
            <tr>
                <td style="width: 33.33%;">
                    <span class="field-label">Датум пријема тужбе од УС</span>
                    <span class="field-value {{ empty($zalba->datum_prijema_tuzbe_od_us) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_prijema_tuzbe_od_us) }}</span>
                </td>
                <td style="width: 33.33%;">
                    <span class="field-label">Датум експедиције одговора ЖК</span>
                    <span class="field-value {{ empty($zalba->datum_ekspedicije_odgovora_zk) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_ekspedicije_odgovora_zk) }}</span>
                </td>
                <td style="width: 33.34%;">
                    <span class="field-label">Датум пријема одлуке УС</span>
                    <span class="field-value {{ empty($zalba->datum_prijema_odluke_us) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_prijema_odluke_us) }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="field-label">Тип пресуде УС</span>
                    <span class="field-value {{ $tipPresude === '-' ? 'field-empty' : '' }}">{{ $tipPresude }}</span>
                </td>
                <td>
                    <span class="field-label">Број одлуке УС</span>
                    <span class="field-value {{ $brojOdlukeUs === '-' ? 'field-empty' : '' }}">{{ $brojOdlukeUs }}</span>
                </td>
                <td>
                    <span class="field-label">Датум доношења одлуке УС</span>
                    <span class="field-value {{ empty($zalba->datum_donosenja_odluke_us) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_donosenja_odluke_us) }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="field-label">Датум решења ЖК по пресуди УС</span>
                    <span class="field-value {{ empty($zalba->datum_resenja_zk_po_presudi_us) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->datum_resenja_zk_po_presudi_us) }}</span>
                </td>
                <td>
                    <span class="field-label">Број решења ЖК по пресуди УС</span>
                    <span class="field-value {{ $brojResenjaPoPresudi === '-' ? 'field-empty' : '' }}">{{ $brojResenjaPoPresudi }}</span>
                </td>
                <td>
                    <span class="field-label">Накнада</span>
                    <span class="field-value {{ $naknadaText === '-' ? 'field-empty' : '' }}">{{ $naknadaText }}</span>
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <span class="field-label">Доставница</span>
                    <span class="field-value {{ empty($zalba->dostavnica) ? 'field-empty' : '' }}">{{ $fmtDate($zalba->dostavnica) }}</span>
                </td>
            </tr>
        </table>
    </div>

    <table class="footer">
        <tr>
            <td>Жалбена комисија Владе — Досије жалбе ({{ $zalba->prijemni_broj ?: 'ID #' . $zalba->id }})</td>
            <td style="text-align: right;">Генерисано: {{ now()->format('d.m.Y. H:i') }}</td>
        </tr>
    </table>
</body>
</html>
