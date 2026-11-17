{{--
    Shopping list PDF (made by dompdf). dompdf only understands simple CSS,
    so this page uses plain tables and inline styles instead of Tailwind.
    DejaVu Sans is built into dompdf and has the ½ ¼ ¾ characters.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Shopping list {{ $weekLabel }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #111827; }
        h1 { font-size: 20px; margin: 0; color: #c2410c; }
        .sub { color: #6b7280; margin: 4px 0 18px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 7px 4px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        .box { width: 14px; }
        .box span { display: inline-block; width: 10px; height: 10px; border: 1px solid #9ca3af; }
        .name { font-weight: bold; }
        .for { color: #6b7280; font-size: 9px; font-weight: normal; }
        .amount { text-align: right; white-space: nowrap; font-weight: bold; width: 90px; }
        .done td { color: #9ca3af; }
        .done .name { text-decoration: line-through; }
        .footer { margin-top: 18px; color: #9ca3af; font-size: 9px; }
    </style>
</head>
<body>
    <h1>{{ config('app.name') }} shopping list</h1>
    <p class="sub">
        Week of {{ $weekLabel }} · {{ $items->count() }} items from {{ $mealCount }} planned meals
    </p>

    @if ($items->isEmpty())
        <p>No meals are planned for this week.</p>
    @else
        <table>
            @foreach ($items as $item)
                @php($done = in_array($item['key'], $checked, true))
                <tr class="{{ $done ? 'done' : '' }}">
                    <td class="box"><span>{!! $done ? '&#10003;' : '&nbsp;' !!}</span></td>
                    <td>
                        <div class="name">{{ $item['name'] }}</div>
                        <div class="for">For {{ implode(', ', $item['recipes']) }}</div>
                    </td>
                    <td class="amount">{{ $item['amount'] }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <p class="footer">Made with {{ config('app.name') }} on {{ now()->format('j M Y') }}. Recipes: {{ $recipeTitles->join(', ') }}.</p>
</body>
</html>
