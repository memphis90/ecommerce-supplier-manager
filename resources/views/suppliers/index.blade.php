<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fornitori</title>
    <style>
        :root { --line:#e5e7eb; --muted:#9ca3af; }
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; margin:0; padding:32px; color:#111827; background:#f9fafb; }
        h1 { font-size:22px; margin:0 0 4px; }
        .sub { color:var(--muted); margin:0 0 24px; font-size:14px; }
        nav { margin-bottom:16px; }
        nav a { color:#2563eb; text-decoration:none; font-size:14px; }
        table { width:100%; border-collapse:collapse; background:#fff; border:1px solid var(--line); border-radius:10px; overflow:hidden; }
        th, td { text-align:left; padding:12px 14px; border-bottom:1px solid var(--line); font-size:14px; }
        th { background:#f3f4f6; font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:.03em; color:#374151; }
        tr:last-child td { border-bottom:none; }
        .name { font-weight:600; }
        .meta { color:#6b7280; font-size:13px; }
        .badge { display:inline-block; padding:2px 8px; border-radius:999px; font-size:12px; font-weight:600; }
        .badge-good { background:#dcfce7; color:#166534; }
        .badge-neutral { background:#f3f4f6; color:#4b5563; }
    </style>
</head>
<body>
    <nav><a href="{{ route('products.index') }}">Prodotti &rarr;</a></nav>
    <h1>Fornitori</h1>
    <p class="sub">Anagrafica fornitori del gestionale</p>

    <table>
        <thead>
            <tr>
                <th>Fornitore</th>
                <th>P. IVA</th>
                <th>Email</th>
                <th>Telefono</th>
                <th>Prodotti forniti</th>
                <th>Stato</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($suppliers as $supplier)
            <tr>
                <td class="name">{{ $supplier->name }}</td>
                <td class="meta">{{ $supplier->vat_number }}</td>
                <td class="meta">{{ $supplier->email }}</td>
                <td class="meta">{{ $supplier->phone }}</td>
                <td>{{ $supplier->products_count }}</td>
                <td>
                    @if ($supplier->active)
                        <span class="badge badge-good">attivo</span>
                    @else
                        <span class="badge badge-neutral">disattivo</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
