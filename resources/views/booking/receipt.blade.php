<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struk #{{ $booking->formatted_invoice_no }} - Lino Sport Center</title>

  <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --mono-font: 'Space Mono', 'Courier New', Courier, monospace;
    }

    body {
      background-color: #e5e5e5;
      font-family: var(--mono-font);
      color: #000000;
      margin: 0;
      padding: 20px 12px;
      -webkit-font-smoothing: antialiased;
    }

    .no-print-bar {
      max-width: 440px;
      margin: 0 auto 16px auto;
      background: #ffffff;
      padding: 10px 14px;
      border-radius: 10px;
      border: 1px solid #000000;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      font-family: system-ui, -apple-system, sans-serif;
    }

    .receipt-wrapper {
      max-width: 300px;
      margin: 0 auto;
      background: #ffffff;
      color: #000000;
      padding: 14px 12px;
      border: 1px solid #000000;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
      font-size: 0.78rem;
      line-height: 1.35;
    }

    .receipt-wrapper.mode-80mm {
      max-width: 360px;
      padding: 18px 16px;
      font-size: 0.84rem;
    }

    .receipt-wrapper.standard-mode {
      max-width: 460px;
      padding: 24px 22px;
      font-size: 0.9rem;
    }

    .receipt-wrapper * {
      color: #000000 !important;
      border-color: #000000 !important;
    }

    .receipt-logo {
      width: 46px;
      height: auto;
      object-fit: contain;
      filter: grayscale(100%) contrast(150%);
      margin-bottom: 4px;
    }

    .divider {
      border: none;
      border-top: 1px dashed #000000 !important;
      margin: 8px 0;
      opacity: 1;
    }

    .divider-solid {
      border: none;
      border-top: 1.5px solid #000000 !important;
      margin: 8px 0;
      opacity: 1;
    }

    .row-line {
      display: flex;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 3px;
    }

    .row-line:last-child {
      margin-bottom: 0;
    }

    @media print {
      body {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
      }

      .no-print-bar {
        display: none !important;
      }

      .receipt-wrapper {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 auto !important;
        width: 100% !important;
        max-width: 52mm !important;
      }

      .receipt-wrapper.mode-80mm {
        max-width: 76mm !important;
      }

      .receipt-wrapper.standard-mode {
        max-width: 100% !important;
      }

      @page {
        margin: 2mm;
        size: auto;
      }
    }
  </style>
</head>
<body>

  @php
    $startDt    = \Carbon\Carbon::parse($booking->start_dt);
    $endDt      = \Carbon\Carbon::parse($booking->end_dt);
    $durHours   = $booking->duration_hours;

    $courtPrice = $booking->court_price;
    $equipTotal = $booking->equipment_total;
    $grandTotal = $booking->total_price;
    $isPaidAll  = $booking->is_fully_paid;
    $paidSoFar  = (int)$booking->paid_amount;
    $remaining  = $booking->remaining_amount;

    if ($isPaidAll) {
      $cashRec = (int)(session('cash_received') ?? request('cash_received') ?? $grandTotal);
      if ($cashRec < $grandTotal) {
        $cashRec = $grandTotal;
      }
      $cashChg = max(0, (int)(session('cash_change') ?? request('cash_change') ?? ($cashRec - $grandTotal)));
    } else {
      $cashRec = $paidSoFar;
      $cashChg = 0;
    }

    $statusLabel = match (true) {
      $booking->status === 'cancelled' => 'DIBATALKAN',
      $booking->status === 'confirmed' && $isPaidAll => 'LUNAS',
      $booking->status === 'confirmed' => 'DP DITERIMA',
      default => 'PENDING',
    };
  @endphp

  <!-- Bar Kontrol Layar (Tidak Ikut Tercetak) -->
  <div class="no-print-bar">
    <div class="d-flex align-items-center gap-2">
      <button onclick="window.history.back()" class="btn btn-outline-dark btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
      </button>
      <div class="btn-group btn-group-sm" role="group">
        <button type="button" class="btn btn-dark" id="btnMode58" onclick="setMode('58')">58mm</button>
        <button type="button" class="btn btn-outline-dark" id="btnMode80" onclick="setMode('80')">80mm</button>
        <button type="button" class="btn btn-outline-dark" id="btnModeStandard" onclick="setMode('standard')">A4</button>
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" onclick="printRawBT()" class="btn btn-success btn-sm fw-bold px-3 d-inline-flex align-items-center gap-1 shadow-sm" title="Kirim langsung ke printer Bluetooth via RawBT">
        <i class="bi bi-bluetooth"></i> RawBT
      </button>
      <button type="button" onclick="window.print()" class="btn btn-dark btn-sm fw-bold px-3">
        <i class="bi bi-printer-fill me-1"></i> Cetak
      </button>
    </div>
  </div>

  <!-- Lembar Struk Ringkas -->
  <div class="receipt-wrapper" id="receiptSheet">

    <div class="text-center">
      <img src="{{ asset('images/logo.png') }}" alt="Logo Lino Sport Center" class="receipt-logo">
      <div class="fw-bold" style="font-size: 0.96rem; letter-spacing: 0.5px;">LINO SPORT CENTER</div>
      <div style="font-size: 0.72rem;">WA: 0823-4379-7911</div>
    </div>

    <hr class="divider">

    <div>
      <div class="row-line">
        <span>No. Struk</span>
        <strong>#{{ $booking->formatted_invoice_no }}</strong>
      </div>
      <div class="row-line">
        <span>Tanggal</span>
        <span>{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</span>
      </div>
      <div class="row-line">
        <span>Pemesan</span>
        <strong>{{ $booking->display_name }}</strong>
      </div>
      @if($booking->approver_name)
      <div class="row-line">
        <span>Kasir/Admin</span>
        <span>{{ $booking->approver_name }}</span>
      </div>
      @endif
    </div>

    <hr class="divider-solid">

    <div>
      <div class="row-line fw-bold">
        <span>{{ $booking->court->name }} ({{ $durHours }} Jam)</span>
        <span>Rp{{ number_format($courtPrice, 0, ',', '.') }}</span>
      </div>
      <div style="font-size: 0.72rem;">
        {{ $startDt->format('d/m/Y') }} &bull; {{ $startDt->format('H:i') }}-{{ $endDt->format('H:i') }}
      </div>
      @if($equipTotal > 0)
      <div class="row-line mt-1">
        <span>Sewa Alat</span>
        <span>Rp{{ number_format($equipTotal, 0, ',', '.') }}</span>
      </div>
      @endif
    </div>

    <hr class="divider-solid">

    <div>
      <div class="row-line fw-bold" style="font-size: 0.88rem;">
        <span>TOTAL</span>
        <span>Rp{{ number_format($grandTotal, 0, ',', '.') }}</span>
      </div>
      <div class="row-line">
        <span>Bayar ({{ strtoupper($booking->payment_method ?? 'QRIS') }})</span>
        <span>Rp{{ number_format($cashRec, 0, ',', '.') }}</span>
      </div>
      @if($cashChg > 0)
      <div class="row-line">
        <span>Kembali</span>
        <span>Rp{{ number_format($cashChg, 0, ',', '.') }}</span>
      </div>
      @endif
      @if($remaining > 0)
      <div class="row-line fw-bold">
        <span>Sisa</span>
        <span>Rp{{ number_format($remaining, 0, ',', '.') }}</span>
      </div>
      @endif
      <div class="row-line fw-bold mt-1">
        <span>Status</span>
        <span>{{ $statusLabel }}</span>
      </div>
    </div>

    <hr class="divider">

    <div class="text-center" style="font-size: 0.72rem;">
      Terima kasih telah bermain!
    </div>

  </div>

  <script>
    function setMode(mode) {
      const sheet = document.getElementById('receiptSheet');
      const btn58 = document.getElementById('btnMode58');
      const btn80 = document.getElementById('btnMode80');
      const btnStandard = document.getElementById('btnModeStandard');

      sheet.classList.remove('mode-80mm', 'standard-mode');
      btn58.className = 'btn btn-outline-dark';
      btn80.className = 'btn btn-outline-dark';
      btnStandard.className = 'btn btn-outline-dark';

      if (mode === 'standard') {
        sheet.classList.add('standard-mode');
        btnStandard.className = 'btn btn-dark';
      } else if (mode === '80') {
        sheet.classList.add('mode-80mm');
        btn80.className = 'btn btn-dark';
      } else {
        btn58.className = 'btn btn-dark';
      }
    }

    function printRawBT() {
      const padCenter = (str, len = 32) => {
        str = String(str || '');
        if (str.length >= len) return str;
        const left = Math.floor((len - str.length) / 2);
        return ' '.repeat(left) + str;
      };

      const padRow = (left, right, len = 32) => {
        left = String(left || '');
        right = String(right || '');
        const spaces = Math.max(1, len - left.length - right.length);
        return left + ' '.repeat(spaces) + right;
      };

      const invoice    = {!! json_encode($booking->formatted_invoice_no) !!};
      const customer   = {!! json_encode($booking->display_name) !!};
      const court      = {!! json_encode($booking->court->name ?? 'Lapangan') !!};
      const dateStr    = {!! json_encode($startDt->format('d/m/Y')) !!};
      const timeStr    = {!! json_encode($startDt->format('H:i') . '-' . $endDt->format('H:i')) !!};
      const duration   = {!! json_encode($durHours) !!};
      const courtPrice = {!! json_encode(number_format($courtPrice, 0, ',', '.')) !!};
      const equipTotal = {!! json_encode($equipTotal) !!};
      const equipStr   = {!! json_encode(number_format($equipTotal, 0, ',', '.')) !!};
      const total      = {!! json_encode(number_format($grandTotal, 0, ',', '.')) !!};
      const paid       = {!! json_encode(number_format($cashRec, 0, ',', '.')) !!};
      const change     = {!! json_encode($cashChg) !!};
      const changeStr  = {!! json_encode(number_format($cashChg, 0, ',', '.')) !!};
      const sisa       = {!! json_encode($remaining) !!};
      const sisaStr    = {!! json_encode(number_format($remaining, 0, ',', '.')) !!};
      const status     = {!! json_encode($statusLabel) !!};

      let text = "";
      text += padCenter("LINO SPORT CENTER") + "\n";
      text += padCenter("WA: 0823-4379-7911") + "\n";
      text += "-".repeat(32) + "\n";
      text += padRow("No. Struk", "#" + invoice) + "\n";
      text += padRow("Pemesan", customer) + "\n";
      text += padRow("Jadwal", dateStr + " " + timeStr) + "\n";
      text += "-".repeat(32) + "\n";
      text += padRow(court + " (" + duration + "j)", "Rp" + courtPrice) + "\n";
      if (equipTotal > 0) {
        text += padRow("Sewa Alat", "Rp" + equipStr) + "\n";
      }
      text += "-".repeat(32) + "\n";
      text += padRow("TOTAL", "Rp" + total) + "\n";
      text += padRow("BAYAR", "Rp" + paid) + "\n";
      if (change > 0) {
        text += padRow("KEMBALI", "Rp" + changeStr) + "\n";
      }
      if (sisa > 0) {
        text += padRow("SISA", "Rp" + sisaStr) + "\n";
      }
      text += padRow("STATUS", status) + "\n";
      text += "-".repeat(32) + "\n";
      text += padCenter("Terima kasih telah bermain!") + "\n\n\n";

      const base64 = btoa(unescape(encodeURIComponent(text)));
      window.location.href = "intent:base64," + base64 + "#Intent;scheme=rawbt;package=ru.a402d.rawbtprinter;end;";
    }

    @if(request()->boolean('autoprint'))
    window.addEventListener('load', function () {
      setTimeout(function () {
        window.focus();
        window.print();
      }, 300);
    });
    @endif
  </script>
</body>
</html>
