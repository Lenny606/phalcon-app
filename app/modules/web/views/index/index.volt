<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ title|e }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, system-ui, Arial, sans-serif; margin: 0; padding: 2rem; background:#0b1020; color:#e6e6f0; }
        .card { max-width: 760px; margin: 6vh auto; background:#121835; border:1px solid #1e285c; border-radius: 12px; overflow:hidden; }
        .hero { padding:2rem 2rem 1rem; border-bottom:1px solid #1e285c; }
        .content { padding:2rem; }
        .badge { display:inline-block; padding:0.2rem 0.5rem; border-radius:6px; background:#0ea5e9; color:#001421; font-weight:600; font-size:0.8rem; }
        code { background:#0d132b; padding:0.2rem 0.4rem; border-radius:6px; }
        a { color:#7dd3fc; }
        .grid { display:grid; grid-template-columns: 1fr; gap:1rem; }
        @media(min-width: 740px) { .grid { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
<div class="card">
  <div class="hero">
    <span class="badge">Phalcon 6 + PHP 8.3</span>
    <h1 style="margin:0.6rem 0 0.2rem">{{ title|e }}</h1>
    <p style="margin:0;color:#b7c0ff">{{ content|e }}</p>
  </div>
  <div class="content">
    <div class="grid">
      <div>
        <h3>Useful links</h3>
        <ul>
          <li>Healthcheck: <a href="/api/v1/health">/api/v1/health</a></li>
          <li>OpenAPI spec: <a href="/openapi.yaml">/openapi.yaml</a></li>
        </ul>
      </div>
      <div>
        <h3>Where things live</h3>
        <ul>
          <li>Web module controllers: <code>app/modules/web/controllers</code></li>
          <li>Web views: <code>app/modules/web/views</code></li>
          <li>API controllers: <code>app/modules/api/controllers/V1</code></li>
          <li>Config & services: <code>app/config</code></li>
        </ul>
      </div>
    </div>
  </div>
</div>
</body>
</html>
