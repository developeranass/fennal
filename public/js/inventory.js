const $ = (id) => document.getElementById(id);
const form = $('form'), dialog = $('dialog');
const token = document.querySelector('meta[name="csrf-token"]').content;
let editingId = null;

async function api(url, method = 'GET', data) {
  const response = await fetch(url, {
    method,
    headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
    body: data ? JSON.stringify(data) : undefined,
  });
  if (response.status === 401 || response.status === 419) location.href = '/login';
  if (response.status === 204) return null;
  const result = await response.json();
  if (!response.ok) throw new Error(result.message || 'Request failed');
  return result;
}

function addRow(body, values) {
  const row = $(body).insertRow();
  for (const value of values) row.insertCell().textContent = value;
  return row;
}

function button(label, onClick) {
  const el = document.createElement('button');
  el.textContent = label;
  el.addEventListener('click', onClick);
  return el;
}

async function load() {
  try {
    const stocks = await api('/stocks');
    $('rows').replaceChildren();
    $('summary').replaceChildren();
    $('message').textContent = stocks.length ? '' : 'No stock yet. Select "Add stock".';

    const groups = {};
    for (const s of stocks) {
      const name = `${s.brand.trim()} - ${s.rice_type.trim()}`;
      (groups[name] ||= []).push(s); // newest entry comes first

      addRow('rows', [s.received_on, s.brand, s.rice_type, s.packets, `Rs. ${s.price_per_packet}`])
        .insertCell()
        .append(button('Edit', () => openForm(s)), button('Delete', () => remove(s)));
    }

    for (const [name, entries] of Object.entries(groups)) {
      const packets = entries.reduce((sum, s) => sum + s.packets, 0);
      const oldest = entries.findLast((s) => s.packets > 0);

      const minus = button('−', () => { minus.disabled = true; adjust(oldest, -1); });
      const plus = button('+', () => { plus.disabled = true; adjust(entries[0], 1); });
      minus.disabled = !oldest;

      addRow('summary', [name, packets, packets * 25]).insertCell().append(minus, plus);
    }
  } catch (error) {
    $('message').textContent = error.message;
  }
}

function openForm(stock = null) {
  form.reset();
  $('error').textContent = '';
  editingId = stock?.id ?? null;
  $('heading').textContent = stock ? 'Edit stock' : 'Add stock';
  form.elements.received_on.value = new Date().toLocaleDateString('en-CA'); // today
  if (stock) {
    for (const field of form.querySelectorAll('[name]')) field.value = stock[field.name];
  }
    if (stock) {
        form.elements.price_per_kg.value = (stock.price_per_packet / 25).toFixed(2);
    }
    showPacketPrice();
    dialog.showModal();
}
function showPacketPrice() {
  const price = form.elements.price_per_kg.value * 25;
  $('packetPrice').textContent = price ? `Price per 25 kg packet: Rs. ${price.toLocaleString('en-PK')}` : '';
}

form.elements.price_per_kg.addEventListener('input', showPacketPrice);

async function remove(stock) {
  if (!confirm(`Delete this ${stock.brand} entry?`)) return;
  try {
    await api(`/stocks/${stock.id}`, 'DELETE');
    await load();
  } catch (error) {
    $('message').textContent = error.message;
  }
}

async function adjust(stock, change) {
  try {
    await api(`/stocks/${stock.id}/adjust`, 'POST', { change });
    await load();
  } catch (error) {
    $('message').textContent = error.message;
  }
}



form.addEventListener('submit', async (event) => {
  event.preventDefault();
  const save = event.submitter;
  save.disabled = true;
  try {
    const data = Object.fromEntries(new FormData(form));
    data.price_per_packet = (data.price_per_kg * 25).toFixed(2);
    delete data.price_per_kg;


    await api(editingId ? `/stocks/${editingId}` : '/stocks', editingId ? 'PUT' : 'POST', data);
    dialog.close();
    await load();
  } catch (error) {
    $('error').textContent = error.message;
  } finally {
    save.disabled = false;
  }
});

$('add').addEventListener('click', () => openForm());
$('cancel').addEventListener('click', () => dialog.close());
load();