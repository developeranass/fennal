<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Fennel Rice orders</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f6f8f3;color:#18231d;font:15px/1.5 sans-serif}
header{background:#1f4d36;color:#fff;border-bottom:8px solid #e3b23c;padding:20px 5%;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px}
h1{margin:0}
main{padding:24px 5%}
button,input,select{font:inherit;padding:8px 12px;border-radius:4px;border:1px solid #9aa99f}
button{cursor:pointer;background:#fff}
.primary{background:#e3b23c;border-color:#e3b23c}
.danger,.error{color:#a8322a}
.error{white-space:pre-line}
.scroll{overflow-x:auto;margin-top:12px}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{text-align:left;padding:12px;border-bottom:1px solid #dde4dc}
td button{margin-right:6px}
dialog{border:0;border-top:8px solid #e3b23c;border-radius:6px;width:min(440px,94vw);padding:24px}
dialog::backdrop{background:#0007}
dialog label{display:block;margin-bottom:10px}
dialog label input,dialog label select{display:block;width:100%}
</style>
</head>
<body>
<header>
  <h1><img src="{{ asset('images/logo.png') }}" alt="Fennel Premium Rice orders" height="90"></h1>
  <div style="display:flex;gap:8px">
    <a href="/inventory" style="color:#fff;align-self:center">Inventory</a>
    <button class="primary" id="add">Add order</button>
    <form method="post" action="/logout">@csrf<button>Log out</button></form>
  </div>
</header>
<main>
  <input id="search" type="search" placeholder="Search name, phone or address" aria-label="Search orders">
  <select id="filter" aria-label="Filter by status">
    <option value="">All statuses</option>
    <option value="pending">Pending</option>
    <option value="delivered">Delivered</option>
    <option value="cancelled">Cancelled</option>
  </select>

    <label>Payment
    <select name="payment_received">
        <option value="0">Not received</option>
        <option value="1">Received</option>
    </select>
    </label>

  <p id="message" role="status">Loading orders…</p>
  <div class="scroll">
    <table>
      <thead><tr><th>#</th><th>Customer</th><th>Rice</th><th>Total</th><th>Status</th><th>Payment</th><th>Actions</th></tr></thead>
      <tbody id="rows"></tbody>
    </table>
  </div>
</main>
<dialog id="dialog">
  <form id="form">
    <h2 id="heading">Add order</h2>
    <label>Customer name <input name="customer_name" required maxlength="100"></label>
    <label>Phone <input name="phone" type="tel" required maxlength="20"></label>
    <label>Address <input name="address" required maxlength="255"></label>
    
    <div id="items"></div>
    <button type="button" id="addItem">+ Add product</button>
    <p><strong id="orderTotal"></strong></p>

    <label>Status <select name="status"><option value="pending">Pending</option><option value="delivered">Delivered</option><option value="cancelled">Cancelled</option></select></label>
    <label>Payment
    <select name="payment_received">
        <option value="0">Not received</option>
        <option value="1">Received</option>
    </select>
    </label>
    <label><span id="dateLabel">Expected payment date</span>
      <input name="payment_date" type="date">
    </label>
    
    
    <p class="error" id="error" role="alert"></p>
    <button class="primary">Save order</button>
    <button type="button" id="cancel">Cancel</button>
  </form>
</dialog>

<template id="itemTemplate">
  <fieldset>
    <label>Rice <input data-field="product" required maxlength="60" value="Super Kernel Rice"></label>
    <label>Bag size (kg) <input data-field="bag_kg" type="number" min="1" max="25" value="5" required></label>
    <label>Number of bags <input data-field="quantity" type="number" min="1" max="1000" value="1" required></label>
    <label>Price per kg (Rs.) <input data-field="rate_per_kg" type="number" min="1" step="0.01" value="380" required></label>
    <button type="button" data-remove>Remove product</button>
  </fieldset>
</template>



<script src="{{ asset('js/orders.js') }}"></script>
</body>
</html>