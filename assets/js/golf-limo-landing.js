(function () {
	'use strict';

	var cfg = window.annamGolfLimo || {};
	var COURSES = Array.isArray(cfg.courses) ? cfg.courses : [];
	var i18n = cfg.i18n || {};
	var earlyFee = Number(cfg.earlyFee) || 200000;
	var holidayMul = Number(cfg.holidayMul) || 1.3;

	var selectedPkg = 'day1';
	var listPkg = 'day1';
	var allRegionsLabel = i18n.allRegions || 'Tất cả';
	var defaultMobileRegion = i18n.defaultMobileRegion || 'Hà Nội';
	var mqMobile = window.matchMedia('(max-width: 899px)');
	var isMobile = mqMobile.matches;
	var activeRegion = isMobile ? defaultMobileRegion : allRegionsLabel;
	var searchTerm = '';
	var cardsExpanded = false;
	var mobileCardLimit = Number(cfg.mobileCardLimit) || 8;
	var bookingContext = { courseId: 0, pkg: 'day1', summary: '', price: '' };

	// Fallback nếu không có sân ở vùng mặc định.
	if (isMobile && !COURSES.some(function (c) { return c.region === activeRegion; })) {
		activeRegion = allRegionsLabel;
	}

	function fmtVND(n) {
		var num = Math.round(Number(n) || 0);
		return num.toLocaleString('vi-VN') + 'đ';
	}

	function pkgLabel(pkg) {
		if (pkg === 'day2') return i18n.day2 || '2 ngày 1 đêm';
		if (pkg === 'day3') return i18n.day3 || '3 ngày 2 đêm';
		return i18n.day1 || 'Trong ngày';
	}

	function getCourse(id) {
		var n = Number(id);
		for (var i = 0; i < COURSES.length; i++) {
			if (Number(COURSES[i].id) === n) return COURSES[i];
		}
		return COURSES[0] || null;
	}

	function calcPrice(course, pkg, early, holiday) {
		if (!course) return 0;
		var base = Number(course[pkg] || course.day1 || 0);
		if (holiday) base = Math.round(base * holidayMul);
		if (early) base += earlyFee;
		return base;
	}

	function isLongNote(note) {
		return String(note || '').indexOf('2 ngày') !== -1;
	}

	function qs(sel, root) {
		return (root || document).querySelector(sel);
	}

	function qsa(sel, root) {
		return Array.prototype.slice.call((root || document).querySelectorAll(sel));
	}

	var calcSelect = qs('#annam-golf-calc-course');
	var calcEarly = qs('#annam-golf-calc-early');
	var calcHoliday = qs('#annam-golf-calc-holiday');
	var calcMeta = qs('#annam-golf-calc-meta');
	var calcNote = qs('#annam-golf-calc-note');
	var calcTotal = qs('#annam-golf-calc-total');
	var chipsEl = qs('#annam-golf-region-chips');
	var tbody = qs('#annam-golf-pricing-tbody');
	var cardsEl = qs('#annam-golf-course-cards');
	var countEl = qs('#annam-golf-table-count');
	var searchInput = qs('#annam-golf-search');
	var moreBtn = qs('#annam-golf-more');
	var modal = qs('#annam-golf-modal');
	var form = qs('#annam-golf-booking-form');
	var successEl = qs('#annam-golf-booking-success');
	var modalSummary = qs('#annam-golf-modal-summary');
	var formError = qs('#annam-golf-form-error');
	var submitBtn = qs('#annam-golf-submit');

	if (!COURSES.length || !calcSelect) return;

	COURSES.forEach(function (c) {
		var opt = document.createElement('option');
		opt.value = String(c.id);
		opt.textContent = c.name + ' (' + c.region + ' • ' + c.km + 'km)';
		calcSelect.appendChild(opt);
	});

	function updateCalculator() {
		var course = getCourse(calcSelect.value);
		if (!course) return;
		var total = calcPrice(course, selectedPkg, calcEarly && calcEarly.checked, calcHoliday && calcHoliday.checked);
		calcMeta.textContent = course.region + ' • ' + course.km + ' km một chiều';
		calcTotal.textContent = fmtVND(total);
		calcNote.textContent = course.note || '';
		calcNote.classList.toggle('is-long', isLongNote(course.note));
	}

	qsa('.annam-golf-pkg__btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			selectedPkg = btn.getAttribute('data-pkg') || 'day1';
			qsa('.annam-golf-pkg__btn').forEach(function (b) {
				b.classList.toggle('is-active', b === btn);
			});
			updateCalculator();
		});
	});

	qsa('.annam-golf-list-pkg__btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			listPkg = btn.getAttribute('data-list-pkg') || 'day1';
			qsa('.annam-golf-list-pkg__btn').forEach(function (b) {
				b.classList.toggle('is-active', b === btn);
			});
			renderList();
		});
	});

	if (moreBtn) {
		moreBtn.addEventListener('click', function () {
			cardsExpanded = true;
			renderList();
		});
	}

	function onViewportChange() {
		var nextMobile = mqMobile.matches;
		if (nextMobile === isMobile) return;
		isMobile = nextMobile;
		cardsExpanded = false;
		if (isMobile && COURSES.some(function (c) { return c.region === defaultMobileRegion; })) {
			activeRegion = defaultMobileRegion;
		} else if (!isMobile) {
			activeRegion = allRegionsLabel;
		}
		renderChips();
		renderList();
	}
	if (typeof mqMobile.addEventListener === 'function') {
		mqMobile.addEventListener('change', onViewportChange);
	} else if (typeof mqMobile.addListener === 'function') {
		mqMobile.addListener(onViewportChange);
	}

	calcSelect.addEventListener('change', updateCalculator);
	if (calcEarly) calcEarly.addEventListener('change', updateCalculator);
	if (calcHoliday) calcHoliday.addEventListener('change', updateCalculator);

	function filteredCourses() {
		var q = String(searchTerm || '').trim().toLowerCase();
		return COURSES.filter(function (c) {
			var matchRegion = activeRegion === allRegionsLabel || c.region === activeRegion;
			var matchQuery =
				!q ||
				String(c.name || '')
					.toLowerCase()
					.indexOf(q) !== -1 ||
				String(c.region || '')
					.toLowerCase()
					.indexOf(q) !== -1;
			return matchRegion && matchQuery;
		});
	}

	function renderChips() {
		if (!chipsEl) return;
		var regions = [allRegionsLabel];
		COURSES.forEach(function (c) {
			if (regions.indexOf(c.region) === -1) regions.push(c.region);
		});
		chipsEl.innerHTML = '';
		regions.forEach(function (reg) {
			var count = reg === allRegionsLabel ? COURSES.length : COURSES.filter(function (c) { return c.region === reg; }).length;
			var btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'annam-golf-chip' + (activeRegion === reg ? ' is-active' : '');
			btn.setAttribute('aria-pressed', activeRegion === reg ? 'true' : 'false');
			btn.textContent = reg + ' (' + count + ')';
			btn.addEventListener('click', function () {
				activeRegion = reg;
				cardsExpanded = false;
				renderChips();
				renderList();
			});
			chipsEl.appendChild(btn);
		});
	}

	function renderTable(rows) {
		if (!tbody) return;
		tbody.innerHTML = '';
		if (!rows.length) {
			tbody.innerHTML =
				'<tr><td colspan="9" style="text-align:center;padding:2rem;color:inherit">' +
				(i18n.empty || '') +
				'</td></tr>';
			return;
		}
		rows.forEach(function (c) {
			var tr = document.createElement('tr');
			var noteClass = 'annam-golf-note' + (isLongNote(c.note) ? ' is-long' : '');
			tr.innerHTML =
				'<td class="is-num">' +
				c.id +
				'</td>' +
				'<td>' +
				escapeHtml(c.region) +
				'</td>' +
				'<td><strong>' +
				escapeHtml(c.name) +
				'</strong></td>' +
				'<td class="is-num">' +
				c.km +
				' km</td>' +
				'<td class="is-num annam-golf-price">' +
				fmtVND(c.day1) +
				'</td>' +
				'<td class="is-num">' +
				fmtVND(c.day2) +
				'</td>' +
				'<td class="is-num">' +
				fmtVND(c.day3) +
				'</td>' +
				'<td><span class="' +
				noteClass +
				'">' +
				escapeHtml(c.note || '') +
				'</span></td>' +
				'<td class="is-num"><button type="button" class="annam-golf-table-book" data-course-id="' +
				c.id +
				'">' +
				(i18n.book || 'Đặt xe') +
				'</button></td>';
			tbody.appendChild(tr);
		});
	}

	function renderCards(rows) {
		if (!cardsEl) return;
		cardsEl.innerHTML = '';
		if (!rows.length) {
			cardsEl.innerHTML = '<p class="annam-golf-section-lead">' + escapeHtml(i18n.empty || '') + '</p>';
			if (moreBtn) moreBtn.hidden = true;
			return;
		}

		var visible = rows;
		var showMore = false;
		if (isMobile && !cardsExpanded && rows.length > mobileCardLimit) {
			visible = rows.slice(0, mobileCardLimit);
			showMore = true;
		}

		visible.forEach(function (c) {
			var price = Number(c[listPkg] || c.day1 || 0);
			var card = document.createElement('article');
			card.className = 'annam-golf-card';
			card.innerHTML =
				'<div class="annam-golf-card__top">' +
				'<div><h3 class="annam-golf-card__name">' +
				escapeHtml(c.name) +
				'</h3><p class="annam-golf-card__meta">' +
				escapeHtml(c.region) +
				' • ' +
				c.km +
				' km</p></div>' +
				'<span class="annam-golf-note' +
				(isLongNote(c.note) ? ' is-long' : '') +
				'">' +
				escapeHtml(c.note || '') +
				'</span></div>' +
				'<div class="annam-golf-card__bottom">' +
				'<span class="annam-golf-card__price">' +
				fmtVND(price) +
				'</span>' +
				'<button type="button" class="annam-golf-table-book" data-course-id="' +
				c.id +
				'" data-pkg="' +
				listPkg +
				'">' +
				(i18n.book || 'Đặt xe') +
				'</button></div>';
			cardsEl.appendChild(card);
		});

		if (moreBtn) {
			moreBtn.hidden = !showMore;
			moreBtn.textContent = (i18n.more || 'Xem thêm sân') + ' (' + (rows.length - visible.length) + ')';
		}
	}

	function renderList() {
		var rows = filteredCourses();
		renderTable(rows);
		renderCards(rows);
		if (countEl) {
			var shown = rows.length;
			if (isMobile && !cardsExpanded && rows.length > mobileCardLimit) {
				shown = mobileCardLimit;
			}
			var tpl = i18n.tableCount || 'Đang hiển thị %1$d / %2$d sân golf';
			countEl.textContent = tpl.replace('%1$d', String(shown)).replace('%2$d', String(COURSES.length));
		}
	}

	function escapeHtml(str) {
		return String(str || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	if (searchInput) {
		searchInput.addEventListener('input', function (e) {
			searchTerm = e.target.value || '';
			cardsExpanded = false;
			renderList();
		});
	}

	document.addEventListener('click', function (e) {
		var bookBtn = e.target.closest('[data-course-id]');
		if (bookBtn) {
			var id = Number(bookBtn.getAttribute('data-course-id'));
			var pkg = bookBtn.getAttribute('data-pkg') || selectedPkg;
			openBookingForCourse(id, pkg);
			return;
		}
		if (e.target.closest('[data-annam-golf-open-calc]')) {
			openBookingFromCalc();
			return;
		}
		var scrollCalc = e.target.closest('[data-annam-golf-scroll-calc]');
		if (scrollCalc) {
			e.preventDefault();
			var hero = qs('#tinh-gia');
			if (hero && typeof hero.scrollIntoView === 'function') {
				hero.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
			window.setTimeout(function () {
				if (calcSelect && typeof calcSelect.focus === 'function') {
					calcSelect.focus({ preventScroll: true });
				}
			}, 450);
			return;
		}
		if (e.target.closest('[data-annam-golf-open]')) {
			openBookingModal();
			return;
		}
		if (e.target.closest('[data-annam-golf-close]')) {
			closeBookingModal();
		}
	});

	function openBookingModal(summary, context) {
		if (!modal || !form || !successEl) return;
		form.hidden = false;
		successEl.hidden = true;
		if (formError) {
			formError.hidden = true;
			formError.textContent = '';
		}

		bookingContext = context || bookingContext;
		var text = summary || bookingContext.summary || '';
		if (!text) {
			var course = getCourse(calcSelect.value);
			if (course) {
				text = course.name + ' (' + course.region + ') • ' + pkgLabel('day1') + ': ' + fmtVND(course.day1);
			}
		}
		if (modalSummary) modalSummary.textContent = text;

		var summaryField = qs('#annam-golf-summary');
		var courseField = qs('#annam-golf-course-field');
		var pkgField = qs('#annam-golf-pkg-field');
		var priceField = qs('#annam-golf-price-field');
		var nonceField = form.querySelector('[name="annam_golf_nonce"]');
		var tsField = form.querySelector('[name="annam_golf_ts"]');

		if (summaryField) summaryField.value = text;
		if (courseField) courseField.value = bookingContext.courseName || '';
		if (pkgField) pkgField.value = bookingContext.pkg || selectedPkg;
		if (priceField) priceField.value = bookingContext.price || '';
		if (nonceField) nonceField.value = cfg.nonce || '';
		if (tsField) tsField.value = String(Math.floor(Date.now() / 1000));

		modal.hidden = false;
		document.body.style.overflow = 'hidden';
		document.documentElement.classList.add('annam-golf-modal-open');
		document.body.classList.add('annam-golf-modal-open');
	}

	function openBookingFromCalc() {
		var course = getCourse(calcSelect.value);
		if (!course) return;
		var total = calcPrice(course, selectedPkg, calcEarly && calcEarly.checked, calcHoliday && calcHoliday.checked);
		var summary = course.name + ' • ' + pkgLabel(selectedPkg) + ' (' + fmtVND(total) + ')';
		openBookingModal(summary, {
			courseId: course.id,
			courseName: course.name,
			pkg: selectedPkg,
			summary: summary,
			price: fmtVND(total),
		});
	}

	function openBookingForCourse(id, pkg) {
		var course = getCourse(id);
		if (!course) return;
		pkg = pkg || 'day1';
		var price = Number(course[pkg] || course.day1 || 0);
		var summary = course.name + ' (' + course.region + ' • ' + course.km + 'km) • ' + pkgLabel(pkg) + ': ' + fmtVND(price);
		openBookingModal(summary, {
			courseId: course.id,
			courseName: course.name,
			pkg: pkg,
			summary: summary,
			price: fmtVND(price),
		});
	}

	function closeBookingModal() {
		if (!modal) return;
		modal.hidden = true;
		document.body.style.overflow = '';
		document.documentElement.classList.remove('annam-golf-modal-open');
		document.body.classList.remove('annam-golf-modal-open');
	}

	if (form) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!cfg.ajaxUrl || !cfg.action) return;

			var fd = new FormData(form);
			fd.append('action', cfg.action);
			if (!fd.get('annam_golf_nonce')) fd.set('annam_golf_nonce', cfg.nonce || '');
			if (!fd.get('annam_golf_page_url')) fd.set('annam_golf_page_url', cfg.pageUrl || window.location.href);

			var original = submitBtn ? submitBtn.textContent : '';
			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.textContent = i18n.sending || 'Đang gửi...';
			}
			if (formError) {
				formError.hidden = true;
				formError.textContent = '';
			}

			fetch(cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: fd,
			})
				.then(function (res) {
					return res.json().then(function (json) {
						return { ok: res.ok, json: json };
					});
				})
				.then(function (result) {
					if (result.json && result.json.success) {
						form.hidden = true;
						successEl.hidden = false;
						if (window.dataLayer && Array.isArray(window.dataLayer)) {
							window.dataLayer.push({
								event: 'golf_limo_lead_success',
								course: bookingContext.courseName || '',
								package: bookingContext.pkg || '',
								price: bookingContext.price || '',
							});
						}
						return;
					}
					var msg =
						(result.json && result.json.data && result.json.data.message) ||
						i18n.submitError ||
						'Không gửi được.';
					if (formError) {
						formError.hidden = false;
						formError.textContent = msg;
					}
				})
				.catch(function () {
					if (formError) {
						formError.hidden = false;
						formError.textContent = i18n.submitError || 'Không gửi được.';
					}
				})
				.finally(function () {
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.textContent = original;
					}
				});
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && modal && !modal.hidden) closeBookingModal();
	});

	updateCalculator();
	renderChips();
	renderList();
})();
