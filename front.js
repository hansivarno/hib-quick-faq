(() => {
	'use strict';
	const handled = new WeakSet();
	const normalize = v => v.normalize('NFKC').toLocaleLowerCase().trim();
	function bind(root) {
		if (handled.has(root)) return;
		handled.add(root);
		const questions = Array.from(root.querySelectorAll(':scope > details.hib-faq-question'));
		if (!questions.length) return;
		const tools = root.querySelector(':scope > .hib-faq-tools');
		const search = tools.querySelector('input');
		const category = tools.querySelector('select');
		const toggle = tools.querySelector('button');
		const status = root.querySelector(':scope > .hib-faq-status');
		const exclusive = questions[0].hasAttribute('name');
		const contents = questions.map(item => normalize([...item.querySelectorAll('summary,.hib-faq-answer')]
			.map(node => node.textContent).join(' ')));
		let timer;
		const visible = () => questions.filter(item => !item.hidden);
		function sync() {
			if (!toggle) return;
			const list = visible();
			const expanded = exclusive ? list.some(item => item.open) : list.length > 0 && list.every(item => item.open);
			toggle.setAttribute('aria-expanded',String(expanded));
			toggle.textContent = expanded ? toggle.dataset.close : toggle.dataset.open;
			toggle.hidden = !list.length || (exclusive && !expanded);
		}
		function filter() {
			const term = normalize(search?.value || '');
			const type = category?.value;
			questions.forEach((item, index) => {
				item.hidden = Boolean((type && item.dataset.category !== type) || (term && !contents[index].includes(term)));
			});
			clearTimeout(timer);
			timer = setTimeout(() => {
				const n = visible().length;
				status.textContent = !term && !type ? '' : n ? status.dataset.count + ' · ' + n : status.dataset.none;
			},250);
			sync();
		}
		tools.hidden = !tools.children.length;
		search?.addEventListener('input',filter);
		category?.addEventListener('change',filter);
		toggle?.addEventListener('click',() => {
			const next = !exclusive && toggle.getAttribute('aria-expanded') !== 'true';
			for (const item of visible()) item.open = next;
			sync();
		});
		for (const item of questions) {
			item.addEventListener('toggle',() => {
				if (exclusive && item.open && !('name' in HTMLDetailsElement.prototype)) {
					for (const other of questions) if (item !== other) other.open = false;
				}
				sync();
			});
		}
		root.addEventListener('hib-faq-target', event => {
			if (!questions.includes(event.target)) return;
			if (event.target.hidden) {
				if (search) search.value = '';
				if (category) category.value = '';
				filter();
			}
			event.target.open = true;
			event.target.querySelector('summary').focus({preventScroll:true});
			event.target.scrollIntoView({block:'start'});
		});
		filter();
	}

	function target() {
		const item = document.getElementById(location.hash.slice(1));
		if (item?.matches('.hib-quick-faq > .hib-faq-question')) {
			item.dispatchEvent(new Event('hib-faq-target',{bubbles:true}));
		}
	}
	function init() {
		document.querySelectorAll('.hib-quick-faq').forEach(bind);
		target();
	}
	window.addEventListener('hashchange', target);
	document.addEventListener('hibe:preview',init);
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',init);
	else init();
})();
