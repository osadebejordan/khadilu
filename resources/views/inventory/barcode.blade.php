<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barcode — {{ $product->name }}</title>
  <style>
    body {
      font-family: 'Courier New', Courier, monospace;
      text-align: center;
      margin: 20px;
      background: #fff;
      color: #000;
    }
    .barcode-sticker {
      width: 240px;
      padding: 12px;
      border: 1px dashed #000;
      border-radius: 8px;
      margin: 0 auto;
    }
    .product-name {
      font-size: 0.9rem;
      font-weight: bold;
      margin-bottom: 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .price {
      font-size: 1.1rem;
      font-weight: bold;
      margin-top: 6px;
    }
    .sku {
      font-size: 0.8rem;
      letter-spacing: 0.1em;
      margin-top: 2px;
    }
    .barcode-sticker svg { max-width: 100%; height: auto; }
    @media screen and (max-width: 320px) {
      body { margin: 8px; }
      .barcode-sticker { width: min(240px, 100%); box-sizing: border-box; }
    }
    @media print {
      .no-print { display: none; }
      body { margin: 0; }
    }
  </style>
  <!-- JsBarcode library for SVG barcode rendering -->
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
</head>
<body>
  <div class="no-print" style="margin-bottom:20px;">
    <button onclick="window.print()" style="padding:10px 20px; background:#0f766e; color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:bold;">🖨 Print Barcode Sticker</button>
  </div>

  <div class="barcode-sticker">
    <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.05em;">Khadilu Phone Hub</div>
    <div class="product-name">{{ $product->name }}</div>
    <div style="font-size:0.75rem;">Grade: {{ $product->quality }}</div>

    <svg id="barcode"></svg>

    <div class="price">₦{{ number_format($product->selling_price, 2) }}</div>
    <div class="sku">{{ $product->sku }}</div>
  </div>

  <script>
    JsBarcode("#barcode", "{{ $product->sku }}", {
      format: "CODE128",
      width: 1.8,
      height: 45,
      displayValue: false
    });
  </script>
</body>
</html>
