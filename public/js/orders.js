const $ = (id) => document.getElementById(id);
const rows = $('rows'), dialog = $('dialog'), form = $('form');
const token = document.querySelector('meta[name="csrf-token"]').content;
let orders = [];
let editingId = null; // null means we are adding

// "await" pauses this function until the reply arrives
async function api(url, method = 'GET', data) {
  const response = await fetch(url, {
    method,
    headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
    body: data ? JSON.stringify(data) : undefined,
  });
  if (response.status === 401 || response.status === 419) {
    location.href = '/login'; // session ended
    throw new Error('Please log in again');
  }
  if (response.status === 204) return null; // deleted, nothing to read
  const result = await response.json();
  if (!response.ok) {
    const details = result.errors ? Object.values(result.errors).flat().join('\n') : result.message;
    throw new Error(details || 'Request failed');
  }
  return result;
}

async function load() {
  try {
    orders = await api('/orders');
    render();
  } catch (error) {
    $('message').textContent = `Could not load orders: ${error.message}`;
  }
}

function cell(row, text) {
  const td = row.insertCell();
  td.textContent = text; // stops customer input running as HTML
  return td;
}

function button(label, className, onClick) {
  const el = document.createElement('button');
  el.textContent = label;
  el.className = className;
  el.addEventListener('click', onClick);
  return el;
}

function render() {
  rows.replaceChildren();
  const term = $('search').value.trim().toLowerCase();
  const status = $('filter').value;
  const shown = orders.filter((o) =>
    (!status || o.status === status) &&
    `${o.customer_name} ${o.phone} ${o.address}`.toLowerCase().includes(term));

  $('message').textContent = shown.length ? ''
    : orders.length ? 'No orders match your search.'
    : 'No orders yet. Select "Add order" to create the first one.';

  for (const order of shown) {
    const row = rows.insertRow();
    cell(row, order.id);
    cell(row, `${order.customer_name}, ${order.phone}, ${order.address}`);
    cell(row, order.items.map((i) => `${i.product}: ${i.quantity} × ${i.bag_kg} kg`).join(', '));
    cell(row, `Rs. ${Number(order.total).toLocaleString('en-PK')}`);
    cell(row, order.status);
   const label = order.payment_received ? 'Received' : 'Not received';
    const date = order.payment_date
      ? ` (${order.payment_received ? 'on' : 'due'} ${order.payment_date})`
      : '';
    cell(row, label + date);
    cell(row, '').append(
      button('Invoice', '', () => window.open(`/orders/${order.id}/invoice`, '_blank')),
      button('Edit', '', () => openForm(order)),
      button('Delete', 'danger', () => remove(order)),
    );
  }
}

function openForm(order = null) {
  form.reset();
  $('error').textContent = '';
  editingId = order?.id ?? null;
  $('heading').textContent = order ? `Edit order #${order.id}` : 'Add order';
  if (order) {
    for (const field of form.querySelectorAll('[name]')) {
    const value = order[field.name];
    // the dropdown uses "1" and "0", but the server sends true and false
    field.value = typeof value === 'boolean' ? Number(value) : value;
    }
  }

  $('items').replaceChildren();
  if (order) order.items.forEach((item) => addItem(item));
  else addItem();
  updateDateField();
  dialog.showModal();
  dialog.showModal();
}
function updateDateField() {
  const received = form.elements.payment_received.value === '1';
  $('dateLabel').textContent = received ? 'Received date' : 'Expected payment date';
  form.elements.payment_date.required = !received;
}

form.elements.payment_received.addEventListener('change', updateDateField);

async function remove(order) {
  if (!confirm(`Delete order #${order.id} for ${order.customer_name}?`)) return;
  try {
    await api(`/orders/${order.id}`, 'DELETE');
    await load();
  } catch (error) {
    $('message').textContent = `Could not delete: ${error.message}`;
  }
}

function readItems() {
  return [...$('items').children].map((box) => Object.fromEntries(
    [...box.querySelectorAll('[data-field]')].map((el) => [el.dataset.field, el.value]),
  ));
}

function updateTotal() {
  const total = readItems().reduce((sum, i) => sum + i.bag_kg * i.quantity * i.rate_per_kg, 0);
  $('orderTotal').textContent = `Total: Rs. ${total.toLocaleString('en-PK')}`;
}

function addItem(item) {
  const box = $('itemTemplate').content.firstElementChild.cloneNode(true);
  if (item) {
    for (const el of box.querySelectorAll('[data-field]')) el.value = item[el.dataset.field];
  }
  box.querySelector('[data-remove]').addEventListener('click', () => {
    if ($('items').children.length > 1) box.remove(); // keep at least one
    updateTotal();
  });
  $('items').append(box);
  updateTotal();
}

$('addItem').addEventListener('click', () => addItem());
$('items').addEventListener('input', updateTotal);



form.addEventListener('submit', async (event) => {
  event.preventDefault();
  const save = event.submitter;
  save.disabled = true; // stops double orders from double clicks
  try {
    const data = Object.fromEntries(new FormData(form));
    data.items = readItems();
    await api(editingId ? `/orders/${editingId}` : '/orders', editingId ? 'PUT' : 'POST', data);
    dialog.close();
    await load();
  } catch (error) {
    $('error').textContent = error.message;
  } finally {
    save.disabled = false;
  }
});

$('search').addEventListener('input', render);
$('filter').addEventListener('change', render);
$('add').addEventListener('click', () => openForm());
$('cancel').addEventListener('click', () => dialog.close());
load();