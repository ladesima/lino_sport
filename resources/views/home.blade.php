<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>503 Service Temporarily Unavailable</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #f4f5f7;
      color: #2d3748;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .error-container {
      max-width: 540px;
      width: 100%;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 40px 36px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }

    .error-code {
      font-size: 3.2rem;
      font-weight: 700;
      color: #c53030;
      line-height: 1;
      margin-bottom: 12px;
      letter-spacing: -1px;
    }

    .error-title {
      font-size: 1.35rem;
      font-weight: 600;
      color: #1a202c;
      margin-bottom: 12px;
    }

    .error-message {
      font-size: 0.95rem;
      line-height: 1.6;
      color: #4a5568;
      margin-bottom: 24px;
    }

    .error-details {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 14px 16px;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.8rem;
      color: #64748b;
      line-height: 1.7;
      margin-bottom: 24px;
    }

    .btn-reload {
      display: inline-block;
      background: #2d3748;
      color: #ffffff;
      border: none;
      border-radius: 6px;
      padding: 10px 18px;
      font-size: 0.88rem;
      font-weight: 500;
      cursor: pointer;
      text-decoration: none;
    }

    .btn-reload:hover {
      background: #1a202c;
    }

    .error-footer {
      margin-top: 24px;
      padding-top: 16px;
      border-top: 1px solid #edf2f7;
      font-size: 0.78rem;
      color: #a0aec0;
    }
  </style>
</head>
<body>
  <div class="error-container">
    <div class="error-code">503</div>
    <h1 class="error-title">Service Temporarily Unavailable</h1>
    <p class="error-message">
      The server is currently unable to handle this request due to a temporary outage or system error. Please try again later.
    </p>
    <div class="error-details">
      Status: 503 Service Unavailable<br>
      Error: SQLSTATE[HY000] [2002] Connection refused<br>
      Timestamp: {{ now()->toIso8601String() }}<br>
      Request ID: {{ strtoupper(substr(md5(request()->ip() . now()->format('YmdHi')), 0, 12)) }}
    </div>
    <button type="button" class="btn-reload" onclick="window.location.reload()">Coba Muat Ulang</button>
    <div class="error-footer">
      HTTP/1.1 &middot; Apache/2.4 &middot; Server Error
    </div>
  </div>
</body>
</html>
