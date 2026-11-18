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
        @page { margin: 40px 44px; }
        body { font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif; font-size: 11px; color: #1d1d1f; }
        h1 { font-size: 24px; margin: 0; color: #000000; font-weight: bold; }
        .sub { color: #6e6e73; margin: 6px 0 20px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; border-top: 2px solid #000000; }
        td { padding: 9px 4px; border-bottom: 1px solid #d2d2d7; vertical-align: top; }
        .box { width: 18px; }
        .box span { display: block; width: 12px; height: 12px; border: 1px solid #1d1d1f; text-align: center; font-size: 10px; line-height: 12px; color: #ffffff; }
        .done .box span { background: #000000; }
        .name { font-weight: bold; font-size: 12px; color: #000000; }
        .for { color: #6e6e73; font-size: 9px; font-weight: normal; margin-top: 2px; }
        .amount { text-align: right; white-space: nowrap; font-weight: bold; width: 90px; color: #000000; }
        .done td, .done .name, .done .amount, .done .for { color: #a1a1a6; }
        .done .name { text-decoration: line-through; }
        .footer { margin-top: 20px; color: #86868b; font-size: 9px; }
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
