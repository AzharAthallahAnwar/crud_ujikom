document.addEventListener('DOMContentLoaded', function(){

  let currentTotal = 0;
  let currentDiskon = 0;
  let currentTotalAkhir = 0;
  let currentDiskonPct = 0;

  const cart = {}; // key = kd_barang

  //bikin format nomernya jadi rupiah ada kumaya lah
  function formatRp(n){
    return new Intl.NumberFormat('id-ID', {minimumFractionDigits:0}).format(n);
  }

  //ngambil inputan diskon manualnya terus di clamp biar gk kurang dari 0 dan lebih dari 100, terus ambil si select yg puynya id_member pilih item yg di selectednya  terus cek apakah dataset-membernya yes atau bukan kalo iya dan lebih kecil dari 95 maka tambahin 5 buat si diskonnya
  //diskonya dikaliin sama si total yg ngasilih hasil diskon pengurang
  function hitungDiskon(total){
    // ambil input diskon persen dari form
    const diskInput = document.querySelector('input[name="diskon"]');
    let userPct = 0;
    if (diskInput) userPct = Number(diskInput.value || 0);

    if (userPct < 0) userPct = 0;
    if (userPct > 100) userPct = 100;

    // cek member
    const sel = document.getElementById('id_member');
    let isMember = false;
    if (sel) {
      const opt = sel.options[sel.selectedIndex];
      isMember = !!(opt && opt.dataset && opt.dataset.member && opt.dataset.member.toLowerCase() === 'yes');
    }

    // hitung effective percent
    let effective = userPct;
    if (isMember) {
      if (userPct < 95) effective = Math.min(100, userPct + 5);
      else effective = userPct;
    }

    currentDiskonPct = effective;
    const amount = Math.round(total * (effective / 100));
    return amount;
  }

  //fungsi buat nampilin ui si tabel informasi data yg dipilih
  //ngeloop si object cartnya  terus bikin varibel subtotal dari hasil perkalian harga sama jumlah terus si total ngitung semua subtotal . lanjud bikin tr innerhtml buaat nampilin inpo data yg dipilih
  //terus deklarasi ulang buat total, dikon sama total akhir terus nampilin mereka bertiga di inputan
  //ngisiin value si items json buat dikirim sama panggil funsi recal kembali buat ngitung ulang si kembalian
  function renderCart(){
    const tbody = document.querySelector('#cartTable tbody');
    tbody.innerHTML = '';
    let total = 0;
    Object.values(cart).forEach(item => {
      const subtotal = item.price * item.qty;
      total += subtotal;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${item.name}</td>
        <td>${formatRp(item.price)}</td>
        <td><input type="number" min="1" value="${item.qty}" data-kd="${item.kd}" class="form-control form-control-sm cart-qty" style="width:80px;"></td>
        <td>${formatRp(subtotal)}</td>
        <td><button type="button" class="btn btn-sm btn-danger btn-remove" data-kd="${item.kd}">x</button></td>
      `;
      tbody.appendChild(tr);
    });

    currentTotal = Math.round(total);
    currentDiskon = Math.round(hitungDiskon(currentTotal));
    currentTotalAkhir = currentTotal - currentDiskon;

    document.getElementById('cartTotal').textContent = formatRp(currentTotal);
    document.getElementById('cartDiskon').value = formatRp(currentDiskon) + ' (' + currentDiskonPct + '%)';
    document.getElementById('cartTotalAkhir').value = formatRp(currentTotalAkhir);

    document.getElementById('items_json').value = JSON.stringify(Object.values(cart).map(i => ({
      kd: i.kd, name: i.name, price: i.price, qty: i.qty
    })));

    recalcKembalian();
  }

  //ambil value inputan bayar teru kurangin sama total akhir terus isi si input kembalian pake variabel kembalian
  function recalcKembalian(){
    const bayar = Number(document.getElementById('cartBayar').value || 0);
    const kembalian = bayar - currentTotalAkhir;
    document.getElementById('cartKembalian').value = formatRp(kembalian < 0 ? 0 : kembalian);
  }

  // add to cart
  //looping setiap tombol add di tampilan barang terus kasih event kalo di clik jalanin funsi

  document.querySelectorAll('.btn-add-to-cart').forEach(btn=>{
    btn.addEventListener('click', function(){
      const kd = this.dataset.kd;
      const name = this.dataset.name;
      const price = Number(this.dataset.price || 0);
      const parent = this.closest('.product-thumbnail');
      const qtyInput = parent.querySelector('.qty-input');
      let qty = Number(qtyInput ? qtyInput.value : 1);
      if (!qty || qty < 1) qty = 1;

      if (cart[kd]) cart[kd].qty += qty;
      else cart[kd] = { kd, name, price, qty };

      renderCart();//panggil funsi rendercart kalo ada perhitungan yg berubah
    });
  });


  // qty change & remove
  //setiap input yg hasil generate dari si render di ketik bakal jalanin funsi yg ngupdate si value qty terus di rendercart
  document.getElementById('cartTable').addEventListener('input', function(e){
    if (e.target.classList.contains('cart-qty')) {
      const kd = e.target.dataset.kd;
      let q = parseInt(e.target.value) || 1;
      if (q < 1) q = 1;
      if (cart[kd]) { cart[kd].qty = q; renderCart(); }
    }
  });

  //sama kaya diatas cuman bedanya klik tombol yg ada btn-removenya terus hapus cartnya dan rendercart kembali
  document.getElementById('cartTable').addEventListener('click', function(e){
    if (e.target.classList.contains('btn-remove')) {
      const kd = e.target.dataset.kd;
      delete cart[kd];
      renderCart();
    }
  });

  // recalc kembalian saat input bayar berubah
  document.getElementById('cartBayar').addEventListener('input', recalcKembalian);

  // ketika member berubah -> recalc
  document.getElementById('id_member').addEventListener('change', function(){
    renderCart();
  });

  // NEW: ketika diskon input berubah -> recalc (fix masalahmu)
  const diskInputElm = document.querySelector('input[name="diskon"]');
  if (diskInputElm) {
    diskInputElm.setAttribute('min', 0);
    diskInputElm.setAttribute('max', 100);
    diskInputElm.value = diskInputElm.value || 0;
    diskInputElm.addEventListener('input', function(){
      // clamp
      let v = Number(this.value || 0);
      if (v < 0) v = 0;
      if (v > 100) v = 100;
      this.value = v;
      renderCart();
    });
  }

  // submit guard
  //ngecek doang biar jalan sesaui alur
  document.getElementById('form-penjualan').addEventListener('submit', function(e){
    const items = Object.values(cart);
    if (items.length === 0) {
      e.preventDefault();
      showError('Cart kosong. Tambahkan minimal 1 item.');
      return;
    }
    const bayar = Number(document.getElementById('cartBayar').value || 0);
    if (bayar < currentTotalAkhir) {
      e.preventDefault();
      showError('Jumlah pembayaran tidak cukup untuk total akhir.');
      return;
    }
    // items_json sudah terisi
  });

  // initial render
  renderCart();

});
