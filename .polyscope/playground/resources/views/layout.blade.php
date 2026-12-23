<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mailbox playground · Laravel {{ app()->version() }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f6f7f9; color: #1c2230; font: 14px/1.5 system-ui, sans-serif; }
        a { color: #c2261c; }
        header { display: flex; flex-wrap: wrap; gap: 4px 16px; align-items: baseline; padding: 16px 24px; background: #fff; border-bottom: 1px solid #e2e5ea; }
        header a { color: inherit; font-size: 16px; font-weight: 600; text-decoration: none; }
        main { display: grid; gap: 24px; max-width: 1200px; margin: 0 auto; padding: 24px; }
        section { min-width: 0; padding: 20px; background: #fff; border: 1px solid #e2e5ea; border-radius: 8px; }
        h2 { margin: 0 0 12px; font-size: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 12px 8px 0; border-top: 1px solid #edeff2; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
        th { color: #5c6474; font-weight: 500; white-space: nowrap; }
        pre { margin: 0; white-space: pre-wrap; font: 13px/1.5 ui-monospace, monospace; }
        iframe { width: 100%; height: 120px; border: 1px solid #e2e5ea; border-radius: 6px; }
        label { display: block; margin-bottom: 12px; color: #5c6474; }
        input:not([type=checkbox]), select, textarea { display: block; width: 100%; margin-top: 4px; padding: 8px 10px; border: 1px solid #cdd2da; border-radius: 6px; background: #fff; color: #1c2230; font: inherit; }
        button { padding: 9px 16px; border: 0; border-radius: 6px; background: #c2261c; color: #fff; font: inherit; font-weight: 600; cursor: pointer; }
        button:hover { background: #a31f17; }
        .muted { color: #5c6474; }
        .badge { display: inline-block; margin: 0 4px 4px 0; padding: 1px 8px; border-radius: 99px; background: #eef0f4; font-size: 12px; }
        .notice { padding: 10px 16px; border-radius: 8px; background: #e3f5e9; color: #14532d; }
        .notice.failed { background: #fde8e6; color: #8a1c14; }
        .stack { display: grid; gap: 24px; align-content: start; min-width: 0; }
        @media (min-width: 900px) { .columns { display: grid; grid-template-columns: 380px minmax(0, 1fr); gap: 24px; align-items: start; } }
        @media (max-width: 899px) { .columns { display: grid; gap: 24px; } }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('playground.index', [], false) }}">Mailbox playground</a>
        <span class="muted">Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</span>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
