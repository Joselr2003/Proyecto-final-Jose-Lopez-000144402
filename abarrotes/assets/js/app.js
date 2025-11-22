// assets/js/app.js
document.addEventListener('DOMContentLoaded', function(){
  const tableBody = document.querySelector('#productos-table tbody');
  const searchInput = document.getElementById('search');
  const btnAdd = document.getElementById('btn-add');
  const modal = document.getElementById('modal');
  const modalTitle = document.getElementById('modal-title');
  const form = document.getElementById('form-product');
  const modalCancel = document.getElementById('modal-cancel');
  const prodCat = document.getElementById('prod-cat');

  function showModal(title){
    modalTitle.textContent = title;
    modal.classList.remove('hidden');
  }
  function hideModal(){
    modal.classList.add('hidden');
    form.reset();
    document.getElementById('prod-id').value = '';
  }

  async function fetchData(q=''){
    const res = await fetch(`php/product_fetch.php?q=${encodeURIComponent(q)}`);
    const data = await res.json();
    renderTable(data.productos);
    populateCategories(data.categorias);
  }

  function populateCategories(cats){
    prodCat.innerHTML = '';
    cats.forEach(c=>{
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.textContent = c.nombre;
      prodCat.appendChild(opt);
    });
  }

  function renderTable(items){
    tableBody.innerHTML = '';
    items.forEach(it=>{
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${it.id}</td>
        <td>${escapeHtml(it.nombre)}</td>
        <td>${escapeHtml(it.categoria || '')}</td>
        <td>$${parseFloat(it.precio).toFixed(2)}</td>
        <td>${it.stock}</td>
        <td>
          <button class="edit" data-id="${it.id}">Editar</button>
          <button class="del" data-id="${it.id}">Eliminar</button>
        </td>
      `;
      tableBody.appendChild(tr);
    });
  }

  function escapeHtml(str){ return String(str||'').replace(/[&<>"']/g, function(m){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];}); }

  // event: buscar
  searchInput.addEventListener('input', ()=> fetchData(searchInput.value.trim()));

  // abrir modal agregar
  btnAdd.addEventListener('click', ()=>{
    showModal('Agregar Producto');
  });

  // cancelar modal
  modalCancel.addEventListener('click', hideModal);

  // submit form -> crear/actualizar
  form.addEventListener('submit', async function(e){
    e.preventDefault();
    const formData = new FormData(form);
    const id = formData.get('id');
    const url = id ? 'php/product_update.php' : 'php/product_create.php';
    const res = await fetch(url, { method: 'POST', body: formData });
    const data = await res.json();
    if (data.ok) {
      hideModal();
      fetchData(searchInput.value.trim());
    } else {
      alert(data.msg || 'Error en la operación');
    }
  });

  // delegación para botones editar/eliminar
  tableBody.addEventListener('click', async function(e){
    if (e.target.matches('button.edit')) {
      const id = e.target.dataset.id;
      // obtener producto mediante fetchData (o nueva ruta) -> aquí reutilizamos product_fetch
      const res = await fetch(`php/product_fetch.php?q=`);
      const data = await res.json();
      const prod = data.productos.find(p=>p.id == id);
      if (prod) {
        document.getElementById('prod-id').value = prod.id;
        document.getElementById('prod-nombre').value = prod.nombre;
        document.getElementById('prod-desc').value = prod.descripcion;
        document.getElementById('prod-precio').value = prod.precio;
        document.getElementById('prod-stock').value = prod.stock;
        // seleccionar categoria tras pequeña espera si aún no cargó
        setTimeout(()=> {
          const opt = Array.from(prodCat.options).find(o=>o.textContent === prod.categoria);
          if (opt) opt.selected = true;
        }, 100);
        showModal('Editar Producto');
      } else {
        alert('Producto no encontrado');
      }
    } else if (e.target.matches('button.del')) {
      const id = e.target.dataset.id;
      if (!confirm('¿Eliminar producto?')) return;
      const fd = new FormData();
      fd.append('id', id);
      const res = await fetch('php/product_delete.php', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.ok) {
        fetchData(searchInput.value.trim());
      } else {
        alert(data.msg || 'Error al eliminar');
      }
    }
  });

  // carga inicial
  fetchData();
});
