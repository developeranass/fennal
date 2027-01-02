<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Fennel Rice inventory</title>
<style>
body{margin:0;background:#f6f8f3;color:#18231d;font:15px/1.5 sans-serif}
header{background:#1f4d36;color:#fff;border-bottom:8px solid #e3b23c;padding:20px 5%;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap}
header a{color:#fff;margin-right:12px}
main{padding:24px 5%;overflow-x:auto}
button,input{font:inherit;padding:8px 12px;border-radius:4px;border:1px solid #9aa99f}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{text-align:left;padding:10px;border-bottom:1px solid #dde4dc}
dialog label{display:block;margin-bottom:10px}
dialog input{display:block;width:100%;box-sizing:border-box}
#error{color:#a8322a;white-space:pre-line}
</style>
</head>
<body>
<header>
  <h1>Inventory</h1>
  <div><a href="/">Orders</a> <button id="add">Add stock</button></div>
</header>
<main>
  <p id="message" role="status">Loading…</p>
  <h2>Current stock by brand</h2>
  <table>
    <thead><tr><th>Brand and rice</th><th>Packets</th><th>Total kg</th><th>Change</th></tr></thead>
    <tbody id="summary"></tbody>
  </table>

  <h2>Stock entries</h2>
  <table>
    <thead><tr><th>Date</th><th>Brand</th><th>Rice</th><th>Packets (25 kg)</th><th>Price per packet</th><th>Actions</th></tr></thead>
    <tbody id="rows"></tbody>
  </table>
</main>
<dialog id="dialog">
  <form id="form">
    <h2 id="heading">Add stock</h2>
    <label>Brand <input name="brand" required maxlength="80"></label>
    <label>Rice type <input name="rice_type" required maxlength="80"></label>
    <label>Number of 25 kg packets <input name="packets" type="number" min="1" required></label>
    <label>Purchase price per kg (Rs.) <input name="price_per_kg" type="number" min="1" step="0.01" required></label>
    <p id="packetPrice"></p>
    <label>Received on <input name="received_on" type="date" required></label>
    <p id="error" role="alert"></p>
    <button>Save</button>
    <button type="button" id="cancel">Cancel</button>
  </form>
</dialog>
<script src="{{ asset('js/inventory.js') }}"></script>
</body>
</html>