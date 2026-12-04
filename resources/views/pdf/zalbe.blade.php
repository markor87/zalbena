<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Извештај: Жалбе</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }
        h1 {
            text-align: center;
            font-size: 16px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
            font-size: 12px;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9fafb;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <h1>Извештај: Жалбе</h1>
    <p style="text-align: center; margin-bottom: {{ !empty($podnosilacImePrezime) ? '10px' : '20px' }};">Датум генерисања: {{ now()->format('d.m.Y H:i') }}</p>

    @if(!empty($podnosilacImePrezime))
        <p style="text-align: center; font-size: 14px; font-weight: bold; margin-bottom: 16px;">
            Подносилац жалбе: {{ $podnosilacImePrezime }}
        </p>
    @endif

    @php
        $showPodnosilacColumn = empty($podnosilacImePrezime);
        // 8 kolona kada se prikazuje i podnosilac, inace 7
        $colspan = $showPodnosilacColumn ? 8 : 7;
    @endphp

    <table>
        <thead>
            <tr>
                <th>Датум пријема жалбе</th>
                <th>Пријемни број</th>
                @if($showPodnosilacColumn)
                    <th>Подносилац жалбе</th>
                @endif
                <th>Институција</th>
                <th>Број решења</th>
                <th>Основ жалбе</th>
                <th>Типови решења</th>
                <th>Статус жалбе</th>
            </tr>
        </thead>
        <tbody>
            @php
                // Group data by institution
                $grouped = collect($data)->groupBy('institucija_podnosioca_zalbe');
            @endphp

            @foreach($grouped as $institucija => $items)
                @foreach($items as $index => $item)
                <tr>
                    <td>{{ $item->datum_prijema_zalbe ? date('d.m.Y', strtotime($item->datum_prijema_zalbe)) : '-' }}</td>
                    <td>{{ $item->prijemni_broj ?: '-' }}</td>
                    @if($showPodnosilacColumn)
                        <td>{{ trim(($item->ime_podnosioca_zalbe ?? '') . ' ' . ($item->prezime_podnosioca_zalbe ?? '')) ?: '-' }}</td>
                    @endif
                    <td>
                        @if($index === 0)
                            {{ $institucija ?? '-' }}
                        @endif
                    </td>
                    <td>{{ $item->broj_resenja ?: '-' }}</td>
                    <td>{{ $item->osnov_zalbe ?? '-' }}</td>
                    <td>{{ $item->tip_resenja ?? '-' }}</td>
                    <td>{{ $item->status_zalbe ?? '-' }}</td>
                </tr>
                @endforeach

                {{-- Total row for this institution --}}
                <tr class="total-row">
                    <td colspan="{{ $colspan }}">Укупно: {{ count($items) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top: 20px; text-align: center; font-size: 14px; font-weight: bold;">
        Укупно записа: {{ count($data) }}
    </p>
</body>
</html>
