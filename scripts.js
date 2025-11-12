// MN — JavaScript leve para landing page
// - Menu mobile com toggle
// - Smooth scroll para âncoras
// - IntersectionObserver para revelar seções
// - Scroll spy (destacar item ativo)
// - Validação simples de formulário

document.addEventListener('DOMContentLoaded', () => {
  const menu = document.getElementById('menu');
  const toggle = document.querySelector('.nav-toggle');
  const links = document.querySelectorAll('.menu a[href^="#"]');
  const skipLink = document.querySelector('.skip-link');
  const crumbsEl = document.getElementById('crumbs');

  // Toggle menu (mobile)
  if (toggle && menu) {
    toggle.addEventListener('click', () => {
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!expanded));
      menu.style.display = expanded ? 'none' : 'flex';
    });
    // Fechar menu com tecla Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        toggle.setAttribute('aria-expanded', 'false');
        menu.style.display = 'none';
      }
    });
  }

  // Smooth scroll e fechar menu ao clicar
  links.forEach(link => {
    link.addEventListener('click', (e) => {
      const id = link.getAttribute('href').slice(1);
      const target = document.getElementById(id);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
      if (window.innerWidth <= 768 && menu) {
        menu.style.display = 'none';
        toggle?.setAttribute('aria-expanded', 'false');
      }
    });
  });

  // IntersectionObserver para revelar seções
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('visible');
    });
  }, { threshold: 0.15 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // Scroll spy
  const sections = Array.from(document.querySelectorAll('section, main.hero')).filter(s => s.id);
  const spy = () => {
    const y = window.scrollY + 120; // compensar header fixo
    let current = sections[0]?.id || '';
    for (const s of sections) {
      if (s.offsetTop <= y) current = s.id;
    }
    links.forEach(a => {
      const href = a.getAttribute('href').slice(1);
      const isActive = href === current;
      a.classList.toggle('active', isActive);
      if (isActive) a.setAttribute('aria-current', 'page');
      else a.removeAttribute('aria-current');
    });

    // Breadcrumbs leves
    if (crumbsEl) {
      const currentLink = Array.from(links).find(a => a.getAttribute('href') === `#${current}`);
      const currentLabel = currentLink ? currentLink.textContent.trim() : 'Início';
      // Remover link clicável para "Início" conforme solicitado
      crumbsEl.innerHTML = `
        <li>Início</li>
        ${current !== 'hero' ? `<li aria-current="page">${currentLabel}</li>` : ''}
      `;
    }
  };
  window.addEventListener('scroll', spy);
  spy();

  // Header: reduzir ao rolar
  const header = document.querySelector('.site-header');
  const shrink = () => {
    if (!header) return;
    header.classList.toggle('shrink', window.scrollY > 20);
  };
  window.addEventListener('scroll', shrink);
  shrink();

  // Carrossel do Hero (troca suave de imagens de fundo)
  const heroSlides = Array.from(document.querySelectorAll('.hero-slider .hero-slide'));
  if (heroSlides.length > 1) {
    let currentIndex = 0;
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const showSlide = (index) => {
      heroSlides.forEach((s, i) => s.classList.toggle('is-active', i === index));
    };
    showSlide(currentIndex);
    if (!prefersReduced) {
      setInterval(() => {
        currentIndex = (currentIndex + 1) % heroSlides.length;
        showSlide(currentIndex);
      }, 6000);
    }
  }

  // Acessibilidade: ao usar o link de pulo, focar o destino
  if (skipLink) {
    skipLink.addEventListener('click', (e) => {
      const href = skipLink.getAttribute('href');
      const id = href && href.startsWith('#') ? href.slice(1) : '';
      const target = id ? document.getElementById(id) : null;
      if (target) {
        // tornar foco navegável temporariamente
        const prevTabIndex = target.getAttribute('tabindex');
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
        // restaurar tabindex após foco
        setTimeout(() => {
          if (prevTabIndex !== null) target.setAttribute('tabindex', prevTabIndex);
          else target.removeAttribute('tabindex');
        }, 1000);
      }
    });
  }

  // Validação simples do formulário
  const form = document.querySelector('form.contact-form');
  if (form) {
    form.addEventListener('submit', (e) => {
      const nome = form.querySelector('input[name="nome"]');
      const email = form.querySelector('input[name="email"]');
      const telefone = form.querySelector('input[name="telefone"]');
      const area = form.querySelector('select[name="area"]');
      const mensagem = form.querySelector('textarea[name="mensagem"]');
      const errors = [];

      const isEmail = (v) => /.+@.+\..+/.test(String(v).trim());
      const isPhone = (v) => /[0-9\-()\s+]{8,}/.test(String(v).trim());

      if (!nome.value.trim()) errors.push('Informe seu nome.');
      if (!isEmail(email.value)) errors.push('Informe um e-mail válido.');
      if (!isPhone(telefone.value)) errors.push('Informe um telefone válido.');
      if (!area.value.trim()) errors.push('Selecione uma área de interesse.');
      if (mensagem.value.trim().length < 10) errors.push('Escreva uma mensagem (mínimo 10 caracteres).');

      if (errors.length) {
        e.preventDefault();
        alert(errors.join('\n'));
      }
    });
  }
});