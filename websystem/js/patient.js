(function () {
  // sample patient data (prototype)
  const sample = [
    { id: 'P-001', name:'Ana Reyes', age:28, phone:'0917-123-4567', address:'Brgy. 15, Cebu City', tags:['pregnant'], notes:'G2P1. Regular checkups, gestational week 28.'},
    { id: 'P-002', name:'Maria Santos', age:32, phone:'0917-987-6543', address:'Brgy. 3, Mandaue', tags:['postnatal'], notes:'Delivered 2 weeks ago. Follow-up scheduled.'},
    { id: 'P-003', name:'Liza Gomez', age:24, phone:'0917-555-3322', address:'Brgy. 7, Lapu-Lapu', tags:[], notes:'First visit. Referred for ultrasound.'}
  ];

  // DOM refs
  let listEl, detailEl, emptyEl, searchEl, filterEl, btnNew;

  function createListItem(p) {
    const li = document.createElement('li');
    li.style.padding = '10px';
    li.style.borderRadius = '8px';
    li.style.cursor = 'pointer';
    li.style.display = 'flex';
    li.style.justifyContent = 'space-between';
    li.style.alignItems = 'center';
    li.style.border = '1px solid transparent';
    li.innerHTML = `
      <div>
        <div style="font-weight:700">${p.name}</div>
        <div style="font-size:13px;color:var(--muted)">${p.id} • ${p.phone}</div>
      </div>
      <div style="font-size:13px;color:var(--muted)">${p.tags.join(', ') || ''}</div>
    `;
    li.addEventListener('click', () => showDetail(p));
    li.addEventListener('mouseover', () => li.style.borderColor = 'rgba(11,7,30,0.04)');
    li.addEventListener('mouseout', () => li.style.borderColor = 'transparent');
    return li;
  }

  function renderList(items) {
    listEl.innerHTML = '';
    if (!items.length) {
      listEl.innerHTML = '<div style="padding:14px;color:var(--muted)">No patients found</div>';
      return;
    }
    items.forEach(p => listEl.appendChild(createListItem(p)));
  }

  function showDetail(p) {
    emptyEl.style.display = 'none';
    detailEl.style.display = 'block';
    document.getElementById('detail-name').textContent = p.name;
    document.getElementById('detail-id').textContent = p.id;
    document.getElementById('detail-age').textContent = p.age;
    document.getElementById('detail-phone').textContent = p.phone;
    document.getElementById('detail-address').textContent = p.address;
    document.getElementById('detail-notes').textContent = p.notes;
  }

  function init() {
    listEl = document.getElementById('patient-list');
    detailEl = document.getElementById('patient-detail');
    emptyEl = document.getElementById('empty');
    searchEl = document.getElementById('search');
    filterEl = document.getElementById('filter');
    btnNew = document.getElementById('btn-new');

    if (!listEl) return; // page not active

    // events
    searchEl.addEventListener('input', function () {
      const q = this.value.toLowerCase().trim();
      const filtered = sample.filter(p => (p.name + ' ' + p.id + ' ' + p.phone).toLowerCase().includes(q));
      renderList(filtered);
    });

    filterEl.addEventListener('change', function () {
      const v = this.value;
      if (v === 'all') renderList(sample);
      else renderList(sample.filter(p => p.tags.includes(v)));
    });

    btnNew.addEventListener('click', () => {
      const name = prompt('New patient name');
      if (!name) return;
      const id = 'P-' + String(Math.floor(Math.random() * 900 + 100));
      const newP = { id, name, age:'—', phone:'—', address:'—', tags:[], notes:'New record.'};
      sample.unshift(newP);
      renderList(sample);
      showDetail(newP);
    });

    renderList(sample);
  }

  document.addEventListener('DOMContentLoaded', init);
})();