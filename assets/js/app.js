// ===== Client-side validation (mirrors the PHP Validator) =====
const RULES = {
  required: v => v.trim() !== '' || 'This field is required.',
  email: v => !v || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || 'Enter a valid email address.',
  name: v => !v || /^[A-Za-z][A-Za-z .'-]{1,49}$/.test(v.trim()) || 'Name must be 2-50 letters.',
  phone: v => !v || /^01[3-9]\d{8}$/.test(v) || 'Phone must be 01XXXXXXXXX (11 digits).',
  password: v => !v || (v.length >= 8 && /[A-Z]/.test(v) && /[a-z]/.test(v) && /\d/.test(v)) || 'Password needs 8+ characters with upper, lower case and a number.',
  match: (v, form, other) => v === form.elements[other].value || 'Passwords do not match.',
  max: (v, form, n) => v.length <= +n || `Maximum ${n} characters.`,
};

function errorBox(input) {
  const label = input.closest('label');
  const next = label && label.nextElementSibling;
  return next && next.classList.contains('error') ? next : null;
}

function validateField(input) {
  const rules = (input.dataset.rules || '').split('|').filter(Boolean);
  let msg = '';
  for (const r of rules) {
    const [name, arg] = r.split(':');
    const res = RULES[name](input.value, input.form, arg);
    if (res !== true) { msg = res; break; }
  }
  if (!msg && input.dataset.serverError) msg = input.dataset.serverError;
  const box = errorBox(input);
  if (box) box.textContent = msg;
  input.classList.toggle('invalid', !!msg);
  return !msg;
}

document.querySelectorAll('form.validate').forEach(form => {
  form.querySelectorAll('[data-rules]').forEach(i => {
    i.addEventListener('blur', () => validateField(i));
    i.addEventListener('input', () => i.classList.contains('invalid') && validateField(i));
  });
  form.addEventListener('submit', e => {
    let ok = true;
    form.querySelectorAll('[data-rules]').forEach(i => { if (!validateField(i)) ok = false; });
    if (!ok) { e.preventDefault(); form.querySelector('.invalid')?.focus(); }
  });
});

// ===== AJAX helpers =====
const CSRF = document.querySelector('meta[name=csrf]').content;
const api = (route, opts = {}) =>
  fetch(BASE_URL + 'index.php?' + route, { ...opts, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json());

function toast(msg, type = 'success') {
  const t = document.getElementById('toast');
  t.textContent = msg; t.className = 'toast show ' + type;
  clearTimeout(t._h); t._h = setTimeout(() => t.className = 'toast', 3000);
}

const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const badge = s => `<span class="badge ${s.toLowerCase().replace(/ /g, '-')}">${esc(s)}</span>`;
const tk = n => '৳' + Number(n).toLocaleString();
const fmt = t => new Date(t.replace(' ', 'T')).toLocaleString([], { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });

function updateStatus(id, status, note = '') {
  const body = new FormData();
  body.append('id', id); body.append('status', status); body.append('note', note); body.append('csrf', CSRF);
  return api('c=delivery&a=updateStatus', { method: 'POST', body }).then(res => {
    toast(res.message, res.ok ? 'success' : 'error');
    if (res.ok && res.stats) {
      const s = res.stats, set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
      set('st-pending', s['Pending']); set('st-out', s['Out for Delivery']); set('st-done', s['Delivered']); set('st-today', s.today); set('st-cod', tk(s.cod));
    }
    return res;
  }).catch(() => { toast('Network error. Try again.', 'error'); return { ok: false }; });
}

// Status buttons in the tables
document.addEventListener('click', async e => {
  const btn = e.target.closest('.js-status');
  if (!btn) return;
  if (btn.dataset.status === 'Delivered' && !confirm('Confirm this order was handed to the customer?')) return;
  btn.disabled = true;
  const res = await updateStatus(btn.dataset.id, btn.dataset.status);
  btn.disabled = false;
  if (!res.ok) return;
  const row = document.getElementById('row-' + btn.dataset.id);
  const d = res.delivery;
  row.querySelector('.status-cell').innerHTML = badge(d.status);
  row.querySelector('.pay').textContent = d.payment_status;
  if (d.status === 'Out for Delivery') {
    btn.dataset.status = 'Delivered'; btn.textContent = 'Mark delivered'; btn.classList.add('green');
  } else {
    row.classList.add('fade'); setTimeout(() => row.remove(), 600);   // delivered orders move to History
  }
});

// Status form on the details page
document.getElementById('statusForm')?.addEventListener('submit', async e => {
  e.preventDefault();
  const f = e.target, note = f.elements.note;
  if (!validateField(note)) return;
  if (f.elements.status.value === 'Delivered' && !confirm('Confirm this order was handed to the customer?')) return;
  const res = await updateStatus(f.elements.id.value, f.elements.status.value, note.value);
  if (!res.ok) return;
  const d = res.delivery;
  document.querySelector('h1 .status-cell').innerHTML = badge(d.status);
  document.querySelectorAll('.pay').forEach(p => p.textContent = d.payment_status);
  document.getElementById('timeline').innerHTML = d.status_log.map(l =>
    `<li>${badge(l.status)} <span>${fmt(l.time)}</span> ${l.note ? '— ' + esc(l.note) : ''}</li>`).join('');
  if (d.status === 'Delivered') {
    f.outerHTML = `<p>This order was delivered on ${fmt(d.delivery_date)}.</p>`;
  } else {
    f.elements.status.value = 'Delivered'; note.value = '';
    const b = f.querySelector('button'); b.textContent = 'Mark as Delivered'; b.classList.add('green');
  }
});

// Quick view modal (AJAX GET, JSON response)
const modal = document.getElementById('modal');
document.addEventListener('click', async e => {
  const btn = e.target.closest('.js-quick');
  if (btn) {
    const res = await api('c=delivery&a=details&id=' + btn.dataset.id);
    if (!res.ok) return toast(res.message || 'Could not load order.', 'error');
    const d = res.delivery;
    modal.querySelector('.modal-body').innerHTML = `
      <h2>Order #${d.order_id} ${badge(d.status)}</h2>
      <p><strong>${esc(d.customer_name)}</strong> · ${esc(d.customer_phone)}</p>
      <p>📍 ${esc(d.delivery_address)}</p>
      <table><tr><th>Product</th><th>Qty</th><th>Subtotal</th></tr>
      ${d.items.map(i => `<tr><td>${esc(i.product)}</td><td>${i.quantity}</td><td>${tk(i.quantity * i.unit_price)}</td></tr>`).join('')}
      <tr class="total"><td colspan="2">Total (${esc(d.payment_method)}, ${esc(d.payment_status)})</td><td>${tk(d.total_amount)}</td></tr></table>
      <p><a href="${BASE_URL}index.php?c=delivery&a=details&id=${d.delivery_id}">Open full details →</a></p>`;
    modal.hidden = false;
  }
  if (e.target === modal || e.target.closest('.close')) modal.hidden = true;
});

// Live "email already registered" check on the register page (AJAX)
const regEmail = document.getElementById('regEmail');
regEmail?.addEventListener('blur', async () => {
  delete regEmail.dataset.serverError;
  if (!validateField(regEmail) || !regEmail.value) return;
  const res = await api('c=auth&a=checkEmail&email=' + encodeURIComponent(regEmail.value));
  if (!res.available) regEmail.dataset.serverError = 'This email is already registered.';
  validateField(regEmail);
});

// Profile picture preview + validation
document.getElementById('photoInput')?.addEventListener('change', e => {
  const file = e.target.files[0], box = errorBox(e.target);
  box.textContent = '';
  if (!file) return;
  if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) { box.textContent = 'Only JPG, PNG or WEBP images allowed.'; e.target.value = ''; return; }
  if (file.size > 2 * 1024 * 1024) { box.textContent = 'Image must be under 2 MB.'; e.target.value = ''; return; }
  document.getElementById('avatarPreview').src = URL.createObjectURL(file);
});
