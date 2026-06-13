<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prodotti &middot; Confronto fornitori</title>
    <style>
        :root { --line:#e5e7eb; --muted:#9ca3af; --bad:#dc2626; }
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; margin:0; padding:32px; color:#111827; background:#f9fafb; }
        h1 { font-size:22px; margin:0 0 4px; }
        .sub { color:var(--muted); margin:0 0 24px; font-size:14px; }
        nav { margin-bottom:16px; }
        nav a { color:#2563eb; text-decoration:none; font-size:14px; }
        table { width:100%; border-collapse:collapse; background:#fff; border:1px solid var(--line); border-radius:10px; overflow:hidden; }
        th, td { text-align:left; padding:12px 14px; border-bottom:1px solid var(--line); font-size:14px; vertical-align:top; }
        th { background:#f3f4f6; font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:.03em; color:#374151; }
        tr:last-child td { border-bottom:none; }
        .muted { color:var(--muted); }
        .name { font-weight:600; }
        .meta { color:#6b7280; font-size:13px; }
        .price { font-variant-numeric: tabular-nums; }
        .badge { display:inline-block; margin-top:6px; padding:2px 8px; border-radius:999px; font-size:12px; font-weight:600; }
        .badge-good { background:#dcfce7; color:#166534; }
        .badge-neutral { background:#f3f4f6; color:#4b5563; }
        .out { color:var(--bad); }
    </style>
</head>
<body>
    <nav><a href="{{ route('suppliers.index') }}">&larr; Fornitori</a></nav>
    <h1>Prodotti</h1>
    <p class="sub">Fornitore attuale vs miglior alternativa (prezzo &rsaquo; quantit&agrave;, esauriti esclusi)</p>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Prodotto</th>
                <th>Categoria</th>
                <th>Prezzo vendita</th>
                <th>Fornitore attuale</th>
                <th>Alternativa migliore</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($products as $product)
            @php
                // Logica nella Facade. Con un alias in config/app.php puoi
                // scrivere ProductFacade::... senza il path completo.
                $current = \App\Facades\ProductFacade::currentOffer($product);   // Supplier|null (con pivot)
                $best    = \App\Facades\ProductFacade::bestAlternative($product); // Supplier|null (con pivot)
                $saving  = ($current && $best)
                    ? (float) $current->pivot->cost - (float) $best->pivot->cost
                    : null;
            @endphp
            <tr>
                <td class="meta">{{ $product->sku }}</td>
                <td class="name">{{ $product->name }}</td>
                <td class="meta">{{ $product->category }}</td>
                <td class="price">&euro; {{ number_format($product->sale_price, 2, ',', '.') }}</td>

                {{-- Fornitore attuale --}}
                <td>
                    @if ($current)
                        <div class="name">{{ $current->name }}</div>
                        <div class="meta">
                            qty: {{ $current->pivot->quantity }}
                            @if ((int) $current->pivot->quantity === 0)
                                &middot; <span class="out">esaurito</span>
                            @endif
                            &middot; <span class="price">&euro; {{ number_format($current->pivot->cost, 2, ',', '.') }}</span>
                        </div>
                    @else
                        <span class="muted">&mdash;</span>
                    @endif
                </td>

                {{-- Alternativa migliore --}}
                <td>
                    @if ($best)
                        <div class="name">{{ $best->name }}</div>
                        <div class="meta">
                            qty: {{ $best->pivot->quantity }}
                            &middot; <span class="price">&euro; {{ number_format($best->pivot->cost, 2, ',', '.') }}</span>
                        </div>
                        @if ($saving > 0)
                            <span class="badge badge-good">risparmi &euro; {{ number_format($saving, 2, ',', '.') }}</span>
                        @elseif ($saving < 0)
                            <span class="badge badge-neutral">attuale pi&ugrave; conveniente</span>
                        @else
                            <span class="badge badge-neutral">stesso prezzo, pi&ugrave; scorte</span>
                        @endif
                    @else
                        <span class="muted">Nessuna alternativa disponibile</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
