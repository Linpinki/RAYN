(() => {
  const api = 'api.php';
  const state = {sort: 'featured', products: [], cart: []};
  const money = value => new Intl.NumberFormat('ru-RU').format(value) + ' ₽';
  const esc = value => String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const imageUrl = name => name ? `assets/products/${encodeURIComponent(name)}` : '';
  const toast = message => { const el=document.querySelector('.toast-message'); el.textContent=message; el.classList.add('is-visible'); window.setTimeout(()=>el.classList.remove('is-visible'),2400); };
  const revealObserver = new IntersectionObserver(entries => entries.forEach(entry => { if(entry.isIntersecting){entry.target.classList.add('is-visible');revealObserver.unobserve(entry.target);} }),{threshold:.12});
  document.querySelectorAll('.reveal').forEach(el=>revealObserver.observe(el));

  const favoritesOnly = new URLSearchParams(location.search).get('favorites') === '1';
  const favorites = new Set();
  try {
    const savedFavorites = JSON.parse(localStorage.getItem('rayn-favorites'));
    if (Array.isArray(savedFavorites)) savedFavorites.forEach(id => favorites.add(Number(id)));
  } catch {
    // The catalog remains usable if browser storage is unavailable or invalid.
  }
  const heart = '<svg class="rayn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linejoin="round" aria-hidden="true"><path d="M12 21 3.8 12.8C-.7 8.3 5.7 2 10.1 6.4L12 8.3l1.9-1.9c4.4-4.4 10.8 1.9 6.3 6.4Z"/></svg>';

  function productCard(product,index){
    const kind=/шапка|кепка/i.test(product.name)?'headwear':product.category==='accessories'?'accessories':'clothing';
    const photo=product.image ? `<img loading="lazy" src="${imageUrl(product.image)}" alt="${esc(product.name)}" onload="this.nextElementSibling.style.display='none'" onerror="this.classList.add('image-missing')">` : '';
    return `<article class="product-card" style="animation-delay:${Math.min(index*55,330)}ms" data-id="${product.id}">
      <div class="product-visual"><a class="product-link" href="index.php?page=product&amp;id=${product.id}" aria-label="${esc(product.name)}">${photo}<div class="product-fallback" data-kind="${kind}"><span class="fallback-shape"></span><span class="fallback-mark">R</span></div>
        </a>${product.tag?`<span class="product-tag">${esc(product.tag)}</span>`:''}<button type="button" class="favorite-button favorite-control" data-favorite="${product.id}" aria-label="В избранное" aria-pressed="${favorites.has(Number(product.id))}">${heart}</button>
      </div><div class="product-meta"><span class="product-name">${esc(product.name)}</span><span class="product-price">${money(product.price)}</span></div><button class="card-buy" data-open="${product.id}">В корзину</button>
    </article>`;
  }

  const catalogFilters = document.getElementById('catalog-filters');
  const numberOfProducts = new Intl.PluralRules('ru-RU');
  const productNouns = {one: 'товар', few: 'товара', many: 'товаров', other: 'товара'};
  const clothingGroups = [
    [/^худи/iu, 'hoodies'],
    [/^свитшот/iu, 'sweatshirts'],
    [/^(футболка|лонг)/iu, 'shirts'],
    [/^брюки/iu, 'pants'],
    [/^пуховик/iu, 'outerwear'],
  ];
  const colorById = {
    1: 'black', 2: 'ivory', 3: 'black', 4: 'ivory', 5: 'black', 6: 'ivory',
    7: 'black', 8: 'black', 9: 'black', 10: 'ivory', 11: 'ivory', 12: 'black',
  };
  let appliedFilters;

  function renderProducts() {
    if (!catalogFilters || !appliedFilters) return;
    const visibleProducts = state.products.filter(product => {
      const group = product.category === 'accessories'
        ? product.category
        : clothingGroups.find(([pattern]) => pattern.test(product.name))?.[1];
      return (!favoritesOnly || favorites.has(Number(product.id)))
        && (appliedFilters.category === 'all' || group === appliedFilters.category)
        && (!appliedFilters.sizes.length || product.sizes.some(size => appliedFilters.sizes.includes(size)))
        && (!appliedFilters.colors.length || appliedFilters.colors.includes(colorById[product.id]))
        && product.price >= appliedFilters.min
        && product.price <= appliedFilters.max;
    });
    if (state.sort === 'price-asc') visibleProducts.sort((a, b) => a.price - b.price);
    if (state.sort === 'price-desc') visibleProducts.sort((a, b) => b.price - a.price);
    const count = visibleProducts.length;
    $('#catalog-count').text(`Найдено: ${count} ${productNouns[numberOfProducts.select(count)]}`);
    $('#catalog-grid').html(visibleProducts.map(productCard).join('') || '<div class="loading-line">Ничего не найдено</div>');
  }

  function applyFilters() {
    const form = new FormData(catalogFilters);
    appliedFilters = {
      category: form.get('category'),
      sizes: form.getAll('size'),
      colors: form.getAll('color'),
      min: Number(form.get('min')),
      max: Number(form.get('max')),
    };
    renderProducts();
  }

  if (catalogFilters) {
    const min = catalogFilters.elements.min;
    const max = catalogFilters.elements.max;
    const price = catalogFilters.querySelector('output');
    const syncPrice = () => {
      price.value = `От ${money(min.value)} — до ${money(max.value)}`;
      const track = min.parentElement;
      const percent = input => (input.value - input.min) / (input.max - input.min) * 100;
      track.style.setProperty('--from', `${percent(min)}%`);
      track.style.setProperty('--to', `${percent(max)}%`);
    };
    min.addEventListener('input', () => {
      min.value = Math.min(Number(min.value), Number(max.value) - Number(min.step));
      syncPrice();
    });
    max.addEventListener('input', () => {
      max.value = Math.max(Number(max.value), Number(min.value) + Number(max.step));
      syncPrice();
    });
    catalogFilters.addEventListener('submit', event => {
      event.preventDefault();
      applyFilters();
    });
    catalogFilters.addEventListener('reset', () => {
      requestAnimationFrame(() => {
        syncPrice();
        applyFilters();
      });
    });
    syncPrice();
    applyFilters();
    $('#catalog-grid').html('<div class="loading-line">Загружаем коллекцию…</div>');
  }

  const accountFavorites = $('#account-favorites');
  function renderAccountFavorites() {
    if (!accountFavorites.length) return;
    const products = state.products.filter(product => favorites.has(Number(product.id)));
    accountFavorites.html(products.length
      ? products.map(productCard).join('')
      : '<p class="dashboard-empty">В избранном пока пусто. <a href="index.php?page=catalog">Посмотреть каталог →</a></p>');
  }

  $.getJSON(api, {action: 'products'}).done(data => {
    state.products = data.products || [];
    renderProducts();
    renderAccountFavorites();
  }).fail(() => {
    $('#catalog-grid').html('<div class="loading-line">Не удалось загрузить каталог</div>');
    accountFavorites.html('<p class="dashboard-empty">Не удалось загрузить избранное.</p>');
  });

  function loadCart(){
    $.getJSON(api,{action:'cart'}).done(data=>{
      state.cart=data.items||[]; $('#cart-count').text(data.count||0).attr('data-empty', String(!data.count)); $('#drawer-count').text(`(${data.count||0})`); $('#cart-total').text(money(data.total||0));
      $('#place-order').prop('hidden',!state.cart.length); if(!state.cart.length){$('#cart-items').html('<p class="empty-cart">Пока здесь пусто.</p>');return;}
      $('#cart-items').html(state.cart.map(item=>`<div class="cart-item"><div class="cart-thumb"><img src="${imageUrl(item.image)}" alt="" onerror="this.style.display='none'"></div><div><div class="cart-item-name">${esc(item.name)}</div><div class="cart-item-size">Размер: ${esc(item.size)}</div><div class="quantity-control"><button data-quantity="-1" data-key="${esc(item.key)}" aria-label="Уменьшить количество">−</button><span>${item.quantity}</span><button data-quantity="1" data-key="${esc(item.key)}" aria-label="Увеличить количество">+</button></div></div><div><div>${money(item.price*item.quantity)}</div><button class="remove-item" data-remove="${esc(item.key)}" aria-label="Убрать товар">×</button></div></div>`).join(''));
    });
  }

  function command(payload){return $.ajax({url:`${api}?action=cart`,method:'POST',contentType:'application/json',data:JSON.stringify(payload),dataType:'json'}).done(data=>{state.cart=data.items||[];$('#cart-count').text(data.count||0).attr('data-empty', String(!data.count));$('#drawer-count').text(`(${data.count||0})`);$('#cart-total').text(money(data.total||0));loadCart();});}
  function showQuick(id){
    location.href='index.php?page=product&id='+encodeURIComponent(id);
  }

  $('[data-thumb]').on('click', function () {
    $('.main-shot').attr('src', this.dataset.thumb);
    $('.detail-photo').attr('class', `detail-photo ${this.dataset.view}`);
    $('[data-thumb]').attr('aria-pressed', 'false');
    this.setAttribute('aria-pressed', 'true');
  });
  const detailError = $('#detail-error');
  $('[name="detail-size"]').on('change', () => detailError.prop('hidden', true));
  $('.purchase').on('click', function () {
    const size = $('[name="detail-size"]:checked').val();
    if (!size) {
      detailError.text('Выбери размер.').prop('hidden', false);
      $('[name="detail-size"]').first().trigger('focus');
      return;
    }
    const button = $(this).prop('disabled', true);
    command({command:'add', id:Number($('.detail').data('id')), size})
      .done(() => toast('Добавлено в корзину'))
      .fail(() => toast('Не удалось добавить товар'))
      .always(() => button.prop('disabled', false));
  });
  const accountDialog = document.getElementById('account-dialog');
  const footerDialog = document.getElementById('footer-dialog');
  const orderDialog = document.getElementById('order-dialog');
  for (const dialog of [accountDialog, footerDialog, orderDialog]) {
    dialog?.addEventListener('click', event => {
      if (event.target !== dialog) return;
      const {top, left, right, bottom} = dialog.getBoundingClientRect();
      if (event.clientX < left || event.clientX > right || event.clientY < top || event.clientY > bottom) {
        dialog.close();
      }
    });
  }

  $('[data-account-open]').on('click', function (event) {
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || !accountDialog?.showModal) return;
    event.preventDefault();
    const frame = accountDialog.querySelector('iframe');
    if (!frame.hasAttribute('src')) {
      const url = new URL(this.href);
      url.searchParams.set('embed', '1');
      frame.src = url.href;
    }
    accountDialog.showModal();
  });

  $('[data-footer-topic]').on('click', function () {
    for (const section of footerDialog.querySelectorAll('[data-footer-content]')) {
      const selected = section.dataset.footerContent === this.dataset.footerTopic;
      section.hidden = !selected;
      section.querySelector('h2').id = selected ? 'footer-dialog-title' : '';
    }
    footerDialog.showModal();
  });

  orderDialog?.addEventListener('close', () => document.getElementById('cart-continue').focus());
  $('#place-order').on('click', function () {
    const button = $(this).prop('disabled', true);
    const status = $('#order-status').empty();
    $.ajax({url: api, method: 'POST', contentType: 'application/json', data: JSON.stringify({command: 'checkout'})})
      .done(order => {
        $('#order-reference').text(order.reference);
        $('#order-amount').text(money(order.total));
        if (orderDialog?.showModal) {
          orderDialog.showModal();
        } else {
          status.text(`Заказ № ${order.reference} сохранён. Сумма ${money(order.total)}.`);
        }
        loadCart();
      })
      .fail(xhr => status.text(xhr.responseJSON?.error || 'Проверь соединение и попробуй снова.'))
      .always(() => button.prop('disabled', false));
  });
  loadCart();
  $('#sort-products').on('change', function () {
    state.sort = this.value;
    renderProducts();
  });
  $('#catalog-grid, #account-favorites').on('click','[data-open]',function(event){event.stopPropagation();showQuick($(this).data('open'));});
  $('.detail-favorite').each(function () {
    this.setAttribute('aria-pressed', String(favorites.has(Number(this.dataset.favorite))));
  });
  $(document).on('click', '[data-favorite]', function () {
    const id = Number(this.dataset.favorite);
    const active = !favorites.delete(id);
    if (active) favorites.add(id);
    try {
      localStorage.setItem('rayn-favorites', JSON.stringify([...favorites]));
    } catch {
      // The selection still works on this page.
    }
    this.setAttribute('aria-pressed', String(active));
    if (favoritesOnly) renderProducts();
    renderAccountFavorites();
  });
  $('.cart-toggle').on('click',()=>{$('.cart-drawer,.drawer-backdrop').addClass('is-open');$('.cart-drawer').attr('aria-hidden','false');loadCart();});
  function closeCart(){$('.cart-drawer,.drawer-backdrop').removeClass('is-open');$('.cart-drawer').attr('aria-hidden','true');}
  $('.drawer-close,.drawer-backdrop').on('click',closeCart);
  $('#cart-items').on('click','[data-remove]',function(){command({command:'remove',key:$(this).data('remove')});});
  $('#cart-items').on('click','[data-quantity]',function(){const item=state.cart.find(x=>x.key===$(this).data('key'));if(item)command({command:'quantity',key:item.key,quantity:item.quantity+Number($(this).data('quantity'))});});
  $('.checkout-button').on('click',()=>toast('Оформление заказа скоро появится'));
  $('.search-toggle').on('click',()=>{$('.search-panel').addClass('is-open').attr('aria-hidden','false');$('#site-search').trigger('focus');});
  $('.search-close').on('click',()=>$('.search-panel').removeClass('is-open').attr('aria-hidden','true'));
  $('#site-search').on('input',function(){const q=this.value.trim().toLowerCase();const found=state.products.filter(p=>p.name.toLowerCase().includes(q));$('.search-results').html(q?found.map(p=>`<a href="#catalog" data-search-id="${p.id}">${esc(p.name)} <span>— ${money(p.price)}</span></a>`).join('')||'<span>Ничего не найдено</span>':'');});
  $('.search-results').on('click','[data-search-id]',function(){const p=state.products.find(x=>Number(x.id)===Number($(this).data('search-id')));$('.search-close').trigger('click');if(p)showQuick(p.id);});
  $('.menu-toggle').on('click', function () {
    const nav = document.getElementById(this.getAttribute('aria-controls'));
    this.setAttribute('aria-expanded', String(nav.classList.toggle('is-open')));
  });
  $('#newsletter-form').on('submit',function(e){e.preventDefault();toast('Спасибо! Ты в списке RAYN');this.reset();});
  document.addEventListener('keydown',e=>{if(e.key==='Escape')closeCart();});
})();
