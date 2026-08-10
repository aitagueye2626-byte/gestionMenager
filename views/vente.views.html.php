<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>StoreManager Pro — Ventes / POS</title>
<style>
  :root{
    --bg: #0b0e17;
    --panel: #121727;
    --panel-border: #232a3f;
    --text: #e7e9f0;
    --muted: #8992a9;
    --teal: #3ddc97;
    --teal-soft: rgba(61,220,151,0.12);
    --red: #ff5d6c;
    --red-soft: rgba(255,93,108,0.12);
    --blue: #4f7cff;
  }
  *{box-sizing:border-box;}
  body{
    margin:0;
    background:var(--bg);
    color:var(--text);
    font-family: "Segoe UI", Roboto, Arial, sans-serif;
    -webkit-font-smoothing:antialiased;
  }

  /* HEADER */
  header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:18px 40px;
    border-bottom:1px solid var(--panel-border);
  }
  .brand{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:700;
    font-size:20px;
  }
  .brand .logo{
    width:32px;height:32px;
    display:flex;align-items:center;justify-content:center;
    font-size:20px;
  }
  nav{display:flex; gap:6px;}
  nav a{
    color:var(--muted);
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    padding:9px 16px;
    border-radius:8px;
    cursor:pointer;
  }
  nav a.active{
    color:var(--teal);
    background:rgba(61,220,151,0.1);
    border:1px solid rgba(61,220,151,0.35);
  }
  nav a:hover:not(.active){ color:var(--text); }

  main{ padding:28px 40px 60px; }

  /* STAT CARDS */
  .stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-bottom:28px;
  }
  .stat-card{
    background:var(--panel);
    border:1px solid var(--panel-border);
    border-left:3px solid var(--teal);
    border-radius:12px;
    padding:20px 22px;
    display:flex;
    align-items:center;
    justify-content:space-between;
  }
  .stat-card.red{ border-left-color:var(--red); }
  .stat-label{
    font-size:12px;
    letter-spacing:0.06em;
    color:var(--muted);
    font-weight:700;
    margin-bottom:8px;
  }
  .stat-value{ font-size:26px; font-weight:700; }
  .stat-icon{
    width:38px;height:38px;
    border-radius:10px;
    display:flex;align-items:center;justify-content:center;
    font-size:18px;
    background:rgba(255,255,255,0.04);
  }

  /* MAIN GRID */
  .grid{
    display:grid;
    grid-template-columns:400px 1fr;
    gap:22px;
    align-items:start;
  }
  .panel{
    background:var(--panel);
    border:1px solid var(--panel-border);
    border-radius:14px;
    padding:24px;
  }
  .panel-title{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:22px;
  }
  .panel-title h2{
    font-size:17px;
    margin:0;
    display:flex;
    align-items:center;
    gap:10px;
  }
  .panel-title h2::before{
    content:"";
    width:4px;height:18px;
    background:var(--teal);
    border-radius:2px;
    display:inline-block;
  }
  .badge{
    font-size:11px;
    color:var(--muted);
    background:rgba(255,255,255,0.04);
    border:1px solid var(--panel-border);
    padding:5px 10px;
    border-radius:6px;
  }

  label{
    display:block;
    font-size:11px;
    letter-spacing:0.05em;
    color:var(--muted);
    font-weight:700;
    margin-bottom:8px;
  }
  .field{ margin-bottom:20px; }
  select, input{
    width:100%;
    background:#0e1320;
    border:1px solid var(--panel-border);
    color:var(--text);
    padding:11px 14px;
    border-radius:8px;
    font-size:14px;
    outline:none;
  }
  select:focus, input:focus{ border-color:var(--teal); }

  .article-row{
    display:grid;
    grid-template-columns:1fr 90px 44px;
    gap:10px;
    align-items:end;
    margin-bottom:16px;
  }
  .add-btn{
    background:var(--teal);
    color:#052014;
    border:none;
    border-radius:8px;
    height:42px;
    font-size:18px;
    font-weight:700;
    cursor:pointer;
  }
  .add-btn:hover{ filter:brightness(1.08); }

  .cart-head{
    display:grid;
    grid-template-columns:1fr 60px 90px;
    font-size:11px;
    color:var(--muted);
    font-weight:700;
    letter-spacing:0.04em;
    padding-bottom:8px;
    border-bottom:1px solid var(--panel-border);
  }
  .cart-empty{
    padding:26px 0;
    text-align:center;
    color:var(--muted);
    font-size:14px;
  }
  .cart-item{
    display:grid;
    grid-template-columns:1fr 60px 90px;
    padding:10px 0;
    border-bottom:1px solid var(--panel-border);
    font-size:14px;
    align-items:center;
  }
  .cart-item .rm{
    color:var(--red);
    cursor:pointer;
    font-size:12px;
    margin-left:8px;
  }

  .total-box{
    background:#0e1320;
    border:1px solid var(--panel-border);
    border-radius:10px;
    text-align:center;
    padding:16px;
    margin:20px 0;
  }
  .total-box .lbl{
    font-size:11px;
    letter-spacing:0.06em;
    color:var(--muted);
    font-weight:700;
    margin-bottom:6px;
  }
  .total-box .amt{
    font-size:24px;
    font-weight:700;
    color:var(--blue);
  }

  .two-col{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
  }

  .validate-btn{
    width:100%;
    margin-top:22px;
    padding:15px;
    border:none;
    border-radius:10px;
    background:linear-gradient(90deg,#3ddc97,#2fb87f);
    color:#052014;
    font-weight:700;
    font-size:14px;
    letter-spacing:0.03em;
    cursor:pointer;
  }
  .validate-btn:hover{ filter:brightness(1.05); }

  /* REGISTRE TABLE */
  table{ width:100%; border-collapse:collapse; }
  thead th{
    text-align:left;
    font-size:11px;
    color:var(--muted);
    letter-spacing:0.05em;
    font-weight:700;
    padding:0 0 12px;
    border-bottom:1px solid var(--panel-border);
  }
  tbody tr.order-row td{
    padding:16px 0;
    vertical-align:top;
    border-bottom:1px solid var(--panel-border);
  }
  .order-id{ color:var(--muted); font-size:13px; }
  .client-name{ font-weight:700; font-size:14px; }
  .client-phone{ color:var(--muted); font-size:12px; margin-top:2px; }
  .total-facture{ color:var(--teal); font-weight:700; }
  .reglement{ font-size:13px; font-weight:600; }
  .reglement.credit{ color:var(--red); }
  .reglement.avance{ color:#f5c26b; }
  .reglement.comptant{ color:var(--teal); }
  .lignes-btn{
    background:rgba(255,255,255,0.05);
    border:1px solid var(--panel-border);
    color:var(--text);
    padding:7px 14px;
    border-radius:7px;
    font-size:12px;
    cursor:pointer;
  }
  .lignes-btn:hover{ border-color:var(--teal); color:var(--teal); }

  .details-panel{
    display:none;
    background:#0e1320;
    border:1px solid var(--panel-border);
    border-radius:10px;
    padding:16px 18px;
    margin:4px 0 14px;
  }
  .details-panel.open{ display:block; }
  .details-title{ color:var(--teal); font-weight:700; font-size:13px; margin-bottom:10px; }
  .details-table{ width:100%; }
  .details-table th{
    font-size:11px; color:var(--muted); text-align:left;
    padding-bottom:8px; font-weight:700;
  }
  .details-table td{ padding:7px 0; font-size:13px; border-top:1px solid var(--panel-border); }
  .details-table td.sous-total{ color:var(--teal); font-weight:600; }

  @media (max-width: 900px){
    header, main{ padding-left:18px; padding-right:18px; }
    .stats{ grid-template-columns:1fr; }
    .grid{ grid-template-columns:1fr; }
  }
</style>
</head>
<body>

<header>
  <div class="brand"><span class="logo">📦</span> StoreManager Pro</div>
  <nav>
    <a>Tableau de Bord</a>
    <a class="active">Ventes / POS</a>
    <a>Gestion Dettes</a>
    <a>Approvisionnements</a>
    <a>Produits &amp; Tiers</a>
  </nav>
</header>

<main>

  <div class="stats">
    <div class="stat-card">
      <div>
        <div class="stat-label">CA ENCAISSÉ NET</div>
        <div class="stat-value" id="stat-ca">92 000 F</div>
      </div>
      <div class="stat-icon">💰</div>
    </div>
    <div class="stat-card red">
      <div>
        <div class="stat-label">ENCOURS CLIENT TOTAL</div>
        <div class="stat-value" id="stat-encours">99 000 F</div>
      </div>
      <div class="stat-icon">🛑</div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-label">COMMANDES ENREGISTRÉES</div>
        <div class="stat-value" id="stat-count">4 ventes</div>
      </div>
      <div class="stat-icon">📊</div>
    </div>
  </div>

  <div class="grid">

    <!-- NOUVELLE VENTE -->
    <div class="panel">
      <div class="panel-title">
        <h2>🛒 Nouvelle Vente</h2>
        <span class="badge">Terminal POS</span>
      </div>

      <div class="field">
        <label>CLIENT ACHETEUR</label>
        <select id="client-select">
          <option>Cisse Awa (783332211)</option>
          <option>Maimouna Diallo (701122334)</option>
          <option>Moussa Sarr (769876543)</option>
          <option>Fama Diouf (781234567)</option>
          <option>Abdou Ndiaye (776543210)</option>
        </select>
      </div>

      <label>SÉLECTION DES ARTICLES</label>
      <div class="article-row">
        <div>
          <label style="margin-bottom:6px;">ARTICLE</label>
          <select id="article-select">
            <option value="Bidon d'huile 5L" data-price="6000">🟡 Bidon d'huile 5L (5)</option>
            <option value="Sac de riz 50kg" data-price="25000">🟡 Sac de riz 50kg</option>
            <option value="Carton de savon" data-price="12000">🟡 Carton de savon</option>
          </select>
        </div>
        <div>
          <label style="margin-bottom:6px;">QTÉ</label>
          <input type="number" id="article-qty" value="1" min="1">
        </div>
        <button class="add-btn" id="add-article" title="Ajouter">+</button>
      </div>

      <div class="cart-head">
        <span>PRODUIT</span><span>QTÉ</span><span>TOTAL</span>
      </div>
      <div id="cart-body">
        <div class="cart-empty" id="cart-empty">Panier vide. Ajoutez des articles.</div>
      </div>

      <div class="total-box">
        <div class="lbl">MONTANT TOTAL NET À PAYER</div>
        <div class="amt"><span id="cart-total">0</span> FCFA</div>
      </div>

      <div class="two-col">
        <div class="field" style="margin-bottom:0;">
          <label>RÈGLEMENT</label>
          <select id="reglement-select">
            <option>Wave</option>
            <option>Orange Money</option>
            <option>Espèces</option>
            <option>Crédit total</option>
          </select>
        </div>
        <div class="field" style="margin-bottom:0;">
          <label>VERSÉ (AVANCE)</label>
          <input type="number" id="avance-input" value="0" min="0">
        </div>
      </div>

      <button class="validate-btn" id="validate-sale">VALIDER LA VENTE (DML)</button>
    </div>

    <!-- REGISTRE -->
    <div class="panel">
      <div class="panel-title">
        <h2>Registre Général des Ventes &amp; Commandes</h2>
      </div>

      <table>
        <thead>
          <tr>
            <th style="width:14%;">ID</th>
            <th style="width:28%;">CLIENT</th>
            <th style="width:20%;">TOTAL FACTURE</th>
            <th style="width:22%;">RÈGLEMENT</th>
            <th style="width:16%;">ACTIONS</th>
          </tr>
        </thead>
        <tbody id="registre-body"></tbody>
      </table>
    </div>

  </div>
</main>

<script>
// ---------- Données initiales (simulent la base) ----------
const orders = [
  {
    id: "CMD-4",
    client: "Maimouna Diallo",
    tel: "701122334",
    total: 15000,
    reglement: "CRÉDIT TOTAL",
    reglementClass: "credit",
    lignes: [
      { produit: "Bidon d'huile 5L", qte: 2, pu: 6000, sousTotal: 12000 },
      { produit: "Carton de savon", qte: 1, pu: 3000, sousTotal: 3000 }
    ]
  },
  {
    id: "CMD-3",
    client: "Moussa Sarr",
    tel: "769876543",
    total: 74000,
    reglement: "AVANCE (CREDIT)",
    reglementClass: "avance",
    lignes: [
      { produit: "Sac de riz 50kg", qte: 2, pu: 25000, sousTotal: 50000 },
      { produit: "Carton de savon", qte: 2, pu: 12000, sousTotal: 24000 }
    ]
  },
  {
    id: "CMD-2",
    client: "Fama Diouf",
    tel: "781234567",
    total: 44000,
    reglement: "AVANCE (CREDIT)",
    reglementClass: "avance",
    lignes: [
      { produit: "Sac de riz 50kg", qte: 1, pu: 25000, sousTotal: 25000 },
      { produit: "Bidon d'huile 5L", qte: 3, pu: 6000, sousTotal: 18000 }
    ]
  },
  {
    id: "CMD-1",
    client: "Abdou Ndiaye",
    tel: "776543210",
    total: 58000,
    reglement: "COMPTANT (WAVE)",
    reglementClass: "comptant",
    lignes: [
      { produit: "Sac de riz 50kg", qte: 2, pu: 25000, sousTotal: 50000 },
      { produit: "Carton de savon", qte: 1, pu: 8000, sousTotal: 8000 }
    ]
  }
];

let nextOrderNum = 5;
let cart = []; // { produit, qte, pu, sousTotal }

const fmt = n => n.toLocaleString('fr-FR').replace(/,/g, ' ');

// ---------- Rendu du registre ----------
function renderRegistre(){
  const body = document.getElementById('registre-body');
  body.innerHTML = '';

  orders.forEach(order => {
    const tr = document.createElement('tr');
    tr.className = 'order-row';
    tr.innerHTML = `
      <td class="order-id">#${order.id}</td>
      <td>
        <div class="client-name">${order.client}</div>
        <div class="client-phone">Tél : ${order.tel}</div>
      </td>
      <td class="total-facture">${fmt(order.total)} F</td>
      <td class="reglement ${order.reglementClass}">${order.reglement}</td>
      <td><button class="lignes-btn" data-id="${order.id}">Lignes</button></td>
    `;
    body.appendChild(tr);

    const detailTr = document.createElement('tr');
    const detailTd = document.createElement('td');
    detailTd.colSpan = 5;
    detailTd.innerHTML = `
      <div class="details-panel" id="details-${order.id}">
        <div class="details-title">Détails Facture :</div>
        <table class="details-table">
          <thead>
            <tr><th>PRODUIT</th><th>QTÉ</th><th>P.U.</th><th>SOUS-TOTAL</th></tr>
          </thead>
          <tbody>
            ${order.lignes.map(l => `
              <tr>
                <td>${l.produit}</td>
                <td>${l.qte}</td>
                <td>${fmt(l.pu)} F</td>
                <td class="sous-total">${fmt(l.sousTotal)} F</td>
              </tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    `;
    detailTr.appendChild(detailTd);
    body.appendChild(detailTr);
  });

  document.querySelectorAll('.lignes-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const panel = document.getElementById('details-' + btn.dataset.id);
      panel.classList.toggle('open');
    });
  });
}

// ---------- Panier ----------
function renderCart(){
  const cartBody = document.getElementById('cart-body');
  const empty = document.getElementById('cart-empty');
  cartBody.querySelectorAll('.cart-item').forEach(el => el.remove());

  if(cart.length === 0){
    empty.style.display = 'block';
  } else {
    empty.style.display = 'none';
    cart.forEach((item, idx) => {
      const row = document.createElement('div');
      row.className = 'cart-item';
      row.innerHTML = `
        <span>${item.produit}</span>
        <span>${item.qte}</span>
        <span>${fmt(item.sousTotal)} F <span class="rm" data-idx="${idx}">✕</span></span>
      `;
      cartBody.appendChild(row);
    });
    cartBody.querySelectorAll('.rm').forEach(rm => {
      rm.addEventListener('click', () => {
        cart.splice(parseInt(rm.dataset.idx), 1);
        renderCart();
      });
    });
  }

  const total = cart.reduce((sum, i) => sum + i.sousTotal, 0);
  document.getElementById('cart-total').textContent = fmt(total);
}

document.getElementById('add-article').addEventListener('click', () => {
  const select = document.getElementById('article-select');
  const opt = select.options[select.selectedIndex];
  const qty = Math.max(1, parseInt(document.getElementById('article-qty').value) || 1);
  const pu = parseInt(opt.dataset.price);
  const produit = opt.value;

  const existing = cart.find(i => i.produit === produit);
  if(existing){
    existing.qte += qty;
    existing.sousTotal = existing.qte * pu;
  } else {
    cart.push({ produit, qte: qty, pu, sousTotal: qty * pu });
  }
  document.getElementById('article-qty').value = 1;
  renderCart();
});

// ---------- Valider la vente ----------
document.getElementById('validate-sale').addEventListener('click', () => {
  if(cart.length === 0){
    alert('Le panier est vide. Ajoutez au moins un article avant de valider.');
    return;
  }

  const clientSelect = document.getElementById('client-select');
  const clientRaw = clientSelect.value;
  const match = clientRaw.match(/^(.*)\s\((\d+)\)$/);
  const clientName = match ? match[1] : clientRaw;
  const clientTel = match ? match[2] : '';

  const reglementSelect = document.getElementById('reglement-select').value;
  const avance = parseInt(document.getElementById('avance-input').value) || 0;
  const total = cart.reduce((sum, i) => sum + i.sousTotal, 0);

  let reglementLabel, reglementClass;
  if(reglementSelect === 'Crédit total' || avance === 0){
    reglementLabel = 'CRÉDIT TOTAL';
    reglementClass = 'credit';
  } else if(avance > 0 && avance < total){
    reglementLabel = 'AVANCE (CREDIT)';
    reglementClass = 'avance';
  } else {
    reglementLabel = `COMPTANT (${reglementSelect.toUpperCase()})`;
    reglementClass = 'comptant';
  }

  const newOrder = {
    id: `CMD-${nextOrderNum++}`,
    client: clientName,
    tel: clientTel,
    total: total,
    reglement: reglementLabel,
    reglementClass: reglementClass,
    lignes: cart.map(i => ({ produit: i.produit, qte: i.qte, pu: i.pu, sousTotal: i.sousTotal }))
  };

  orders.unshift(newOrder);
  cart = [];
  document.getElementById('avance-input').value = 0;

  renderRegistre();
  renderCart();
  updateStats();
});

// ---------- Statistiques ----------
function updateStats(){
  const caNet = orders
    .filter(o => o.reglementClass === 'comptant')
    .reduce((sum, o) => sum + o.total, 0)
    + orders
    .filter(o => o.reglementClass === 'avance')
    .reduce((sum, o) => sum + Math.round(o.total * 0.5), 0); // estimation avance

  const encours = orders
    .filter(o => o.reglementClass !== 'comptant')
    .reduce((sum, o) => sum + o.total, 0);

  document.getElementById('stat-ca').textContent = fmt(caNet) + ' F';
  document.getElementById('stat-encours').textContent = fmt(encours) + ' F';
  document.getElementById('stat-count').textContent = orders.length + ' ventes';
}

// ---------- Initialisation ----------
renderRegistre();
renderCart();
updateStats();
</script>

</body>
</html>