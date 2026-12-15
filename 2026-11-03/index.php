<?php
$files = glob(__DIR__ . '/*') ?: [];
$files = array_values(array_filter($files, static function (string $path): bool {
    return is_file($path)
        && basename($path) !== 'index.php'
        && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['php', 'html', 'css'], true);
}));
usort($files, static fn (string $a, string $b): int => strnatcasecmp(basename($a), basename($b)));
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dateien in der Preview</title>
  <style>
    :root {
      color-scheme: light;
      font-family: Inter, ui-sans-serif, system-ui, sans-serif;
      background: #f4f6fb;
      color: #182033;
    }
    * { box-sizing: border-box; }
    body { margin: 0; padding: 48px 20px; }
    main { width: min(760px, 100%); margin: 0 auto; }
    header { margin-bottom: 28px; }
    .eyebrow {
      margin: 0 0 8px;
      color: #5865d8;
      font-size: .78rem;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
    }
    h1 { margin: 0; font-size: clamp(2rem, 6vw, 3rem); letter-spacing: -.04em; }
    header p:last-child { color: #667085; line-height: 1.6; }
    section {
      margin: 16px 0;
      padding: 20px;
      border: 1px solid #e2e6f0;
      border-radius: 16px;
      background: #fff;
      box-shadow: 0 8px 24px rgb(25 35 70 / 4%);
    }
    h2 { margin: 0 0 12px; font-size: 1rem; }
    ul { display: grid; gap: 8px; margin: 0; padding: 0; list-style: none; }
    a {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 11px 13px;
      border-radius: 10px;
      background: #f7f8fc;
      color: #3441b8;
      text-decoration: none;
    }
    a:hover, a:focus-visible { background: #eceeff; outline: 2px solid #aeb5ff; }
    .type { color: #788099; font-size: .78rem; }
    .php a { background: #eef0ff; font-weight: 700; }
    .php .type { color: #4652c7; }
  </style>
</head>
<body>
  <main>
    <header>
      <a class="back" href="/">← Alle Projektdateien</a>
      <p class="eyebrow">Ordner 2026-11-03</p>
      <h1>Dateien in der Preview</h1>
      <p>Neue PHP-, HTML- und CSS-Dateien in diesem Ordner erscheinen automatisch. PHP-Dateien werden beim Öffnen ausgeführt.</p>
    </header>
    <section>
      <ul>
        <?php foreach ($files as $path): ?>
          <?php $file = basename($path); ?>
          <li>
            <a href="/2026-11-03/<?= rawurlencode($file) ?>">
              <span><?= htmlspecialchars($file, ENT_QUOTES, 'UTF-8') ?></span>
              <span class="type"><?= strtoupper(pathinfo($file, PATHINFO_EXTENSION)) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
        <?php if (!$files): ?>
          <li class="empty">In diesem Ordner sind noch keine PHP-, HTML- oder CSS-Dateien.</li>
        <?php endif; ?>
      </ul>
    </section>
  </main>
</body>
</html>
