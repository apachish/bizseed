(function () {
	var f = document.getElementById('bizseed-form');
	if (!f) { return; }
	var log = document.getElementById('bizseed-log'), bar = document.getElementById('bizseed-bar'), ex = document.getElementById('bizseed-existing');
	var gen = document.getElementById('bz-gen'), del = document.getElementById('bz-del'), biz = document.getElementById('bz-business');
	var T = BIZSEED.t;

	function post(action, extra) {
		var d = new FormData(f);
		d.append('action', action);
		Object.keys(extra || {}).forEach(function (k) { d.append(k, extra[k]); });
		return fetch(BIZSEED.ajax, { method: 'POST', credentials: 'same-origin', body: d }).then(function (r) { return r.json(); }).then(function (j) {
			if (!j.success) { throw new Error(typeof j.data === 'string' ? j.data : T.error); }
			return j.data;
		});
	}
	function busy(b) { gen.disabled = del.disabled = b; }
	function toggle() {
		var c = biz.value === 'custom';
		document.getElementById('bz-custom-row').style.display = c ? '' : 'none';
		document.getElementById('bz-gold-row').style.display = c ? 'none' : '';
		f.elements.cats.disabled = c;
	}
	var src = document.getElementById('bz-source'), svc = document.getElementById('bz-svc');
	function toggleSrc() { svc.style.display = (src.value === 'service' && biz.value !== 'custom') ? '' : 'none'; }
	src.addEventListener('change', toggleSrc); biz.addEventListener('change', toggleSrc); toggleSrc();
	document.getElementById('bz-test').addEventListener('click', function () {
		log.textContent = '...';
		post('bizseed_test').then(function (d) { log.textContent = d.message; }).catch(function (e) { log.textContent = e.message; });
	});
	biz.addEventListener('change', toggle); toggle();

	gen.addEventListener('click', function () {
		busy(true); log.textContent = ''; bar.style.display = 'block'; bar.value = 0;
		var withImg = f.elements.images.checked;
		var created = 0;

		function products(off) {
			var total = parseInt(f.elements.products.value, 10) || 1;
			if (off >= total) { bar.value = 100; log.textContent += '\n' + T.finished; busy(false); setTimeout(function () { location.reload(); }, 800); return; }
			post('bizseed_products', { offset: off }).then(function (r) {
				bar.value = Math.round(r.done / r.total * 100);
				log.textContent = T.cats_done + ': ' + created + '\n' + T.prods + ': ' + r.done + ' / ' + r.total;
				products(r.done);
			}).catch(function (e) { log.textContent += '\n' + e.message; busy(false); });
		}
		function catimgs(off) {
			post('bizseed_catimgs', { offset: off }).then(function (r) {
				log.textContent = T.cats_done + ': ' + created + '\n' + T.cimgs + ': ' + r.done + ' / ' + r.total;
				if (r.done >= r.total) { products(0); } else { catimgs(r.done); }
			}).catch(function (e) { log.textContent += '\n' + e.message; busy(false); });
		}
		post('bizseed_cats').then(function (d) {
			created = d.created;
			log.textContent = T.cats_done + ': ' + created + '\n';
			if (withImg) { catimgs(0); } else { products(0); }
		}).catch(function (e) { log.textContent = e.message; busy(false); });
	});

	del.addEventListener('click', function () {
		if (!window.confirm(T.sure)) { return; }
		busy(true); bar.style.display = 'none';
		(function step() {
			post('bizseed_delete').then(function (r) {
				if (r.left > 0) { step(); return; }
				log.textContent = T.deleted; ex.textContent = '0'; busy(false);
			}).catch(function (e) { log.textContent = e.message; busy(false); });
		})();
	});
})();
