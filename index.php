<?php
$raw = file_get_contents(__DIR__ . '/data/movies.json');
$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
$movies = json_decode($raw, true) ?: [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>API Film Perang 2021–2026 (50 Endpoints)</title>
  <style>
    :root {
      --bg: #0f172a;
      --card: #1e293b;
      --border: #334155;
      --text: #f8fafc;
      --muted: #94a3b8;
      --accent: #38bdf8;
      --green: #4ade80;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.5;
    }
    .container { max-width: 1120px; margin: 0 auto; padding: 24px 16px; }
    header {
      border-bottom: 1px solid var(--border);
      padding-bottom: 20px;
      margin-bottom: 24px;
    }
    h1 { margin: 0 0 8px; font-size: 1.8rem; }
    .subtitle { color: var(--muted); margin: 0; }
    .grid-endpoints {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 12px;
      margin-bottom: 28px;
    }
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 14px 16px;
    }
    .card a { color: var(--accent); text-decoration: none; font-family: monospace; font-size: 0.9rem; }
    .card a:hover { text-decoration: underline; }
    .filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
    .btn {
      background: var(--card);
      color: var(--text);
      border: 1px solid var(--border);
      padding: 6px 14px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 0.9rem;
    }
    .btn.active, .btn:hover { border-color: var(--accent); color: var(--accent); }
    table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 10px; overflow: hidden; }
    th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
    th { background: #0b1220; color: var(--muted); font-weight: 600; }
    .badge {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 999px;
      background: rgba(56, 189, 248, 0.15);
      color: var(--accent);
      font-size: 0.8rem;
      font-weight: 600;
    }
    .endpoint-link { color: var(--green); font-family: monospace; text-decoration: none; }
    .endpoint-link:hover { text-decoration: underline; }
    pre {
      background: #020617;
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 14px;
      overflow-x: auto;
      font-size: 0.85rem;
      max-height: 360px;
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <h1>API Film Perang 2021–2026</h1>
      <p class="subtitle">REST API JSON dengan 50 film perang terverifikasi (2021–2026) siap pakai di XAMPP &amp; GitHub.</p>
    </header>

    <div class="grid-endpoints">
      <div class="card">
        <strong>Semua Film (50)</strong><br />
        <a href="api.php" target="_blank">GET api.php</a>
      </div>
      <div class="card">
        <strong>Daftar 50 Endpoints</strong><br />
        <a href="api.php?action=endpoints" target="_blank">GET api.php?action=endpoints</a>
      </div>
      <div class="card">
        <strong>Filter Tahun / Cari</strong><br />
        <a href="api.php?year=2024" target="_blank">GET api.php?year=2024</a>
      </div>
      <div class="card">
        <strong>Sumber Data (Sources)</strong><br />
        <a href="api.php?action=sources" target="_blank">GET api.php?action=sources</a>
      </div>
    </div>

    <h3>Live JSON Preview</h3>
    <pre id="preview">Klik tombol "Test" pada salah satu film di bawah untuk melihat respons JSON-nya...</pre>

    <h3>Daftar 50 API Film Perang (2021–2026)</h3>
    <div class="filters">
      <button class="btn active" onclick="filterYear('all', this)">Semua (50)</button>
      <button class="btn" onclick="filterYear('2021', this)">2021</button>
      <button class="btn" onclick="filterYear('2022', this)">2022</button>
      <button class="btn" onclick="filterYear('2023', this)">2023</button>
      <button class="btn" onclick="filterYear('2024', this)">2024</button>
      <button class="btn" onclick="filterYear('2025', this)">2025</button>
      <button class="btn" onclick="filterYear('2026', this)">2026</button>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Judul Film</th>
          <th>Tahun</th>
          <th>Negara</th>
          <th>API Endpoint</th>
          <th>Sumber</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="movieRows">
        <?php foreach ($movies as $m): ?>
        <tr data-year="<?= htmlspecialchars((string)$m['year']) ?>">
          <td><?= (int)$m['id'] ?></td>
          <td><strong><?= htmlspecialchars($m['title']) ?></strong><br><small style="color:#94a3b8"><?= htmlspecialchars($m['subgenre']) ?></small></td>
          <td><span class="badge"><?= (int)$m['year'] ?></span></td>
          <td><?= htmlspecialchars($m['country']) ?></td>
          <td><a class="endpoint-link" href="api.php?id=<?= (int)$m['id'] ?>" target="_blank">/api.php?id=<?= (int)$m['id'] ?></a></td>
          <td><a style="color:#38bdf8" href="<?= htmlspecialchars($m['sources']['wikipedia']) ?>" target="_blank">Wikipedia</a></td>
          <td><button class="btn" onclick="testEndpoint('api.php?id=<?= (int)$m['id'] ?>')">Test</button></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <script>
    function filterYear(year, btn) {
      document.querySelectorAll('.filters .btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      document.querySelectorAll('#movieRows tr').forEach(tr => {
        tr.style.display = (year === 'all' || tr.dataset.year === year) ? '' : 'none';
      });
    }

    async function testEndpoint(url) {
      const pre = document.getElementById('preview');
      pre.textContent = 'Memuat ' + url + '...';
      try {
        const res = await fetch(url);
        const data = await res.json();
        pre.textContent = JSON.stringify(data, null, 2);
      } catch (err) {
        pre.textContent = 'Error: ' + err.message;
      }
    }
  </script>
</body>
</html>
