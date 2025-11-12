<?php
// MN — Landing one-page com backend PHP para formulário
declare(strict_types=1);
session_start();
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MN — Advogados Associados | Defesa moderna e eficiente</title>
  <meta name="description" content="Escritório de advocacia com atuação em Direito do Consumidor, Trabalhista, Família e Cível. Atendimento moderno, transparente e humanizado." />
  <meta name="theme-color" content="#0c1a2a" />
  <meta property="og:title" content="MN — Advogados Associados" />
  <meta property="og:description" content="Atuação moderna e especializada. Agende sua consulta e receba orientação clara." />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="http://localhost:8000/" />
  <meta property="og:image" content="/assets/img/favicon.svg" />
  <link rel="canonical" href="http://localhost:8000/" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="MN — Advogados Associados" />
  <meta name="twitter:description" content="Atuação moderna e especializada. Agende sua consulta e receba orientação clara." />
  <meta name="twitter:image" content="http://localhost:8000/assets/img/favicon.svg" />
  <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml" />
  <!-- Tipografia moderna -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/styles.css" />
  <script defer src="/scripts.js"></script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "LegalService",
    "name": "MN — Advogados Associados",
    "url": "http://localhost:8000/",
    "logo": "http://localhost:8000/assets/img/favicon.svg",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "SRTVN Quadra 701",
      "addressLocality": "Brasília",
      "addressRegion": "DF",
      "postalCode": "70000-000",
      "addressCountry": "BR"
    },
    "telephone": "+55 61 98221-0515",
    "email": "contato@advogadosmn.com.br"
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      {"@type": "Question","name": "Quais documentos preciso enviar?","acceptedAnswer": {"@type": "Answer","text": "Em geral: RG, CPF, comprovante de residência e documentos relacionados ao caso (contratos, notificações, comprovantes). Após a análise, indicamos a lista completa."}},
      {"@type": "Question","name": "Quanto tempo leva para ter uma resposta inicial?","acceptedAnswer": {"@type": "Answer","text": "Normalmente respondemos em até 1 dia útil. Em casos urgentes, priorizamos o atendimento."}},
      {"@type": "Question","name": "O atendimento pode ser online?","acceptedAnswer": {"@type": "Answer","text": "Sim. Realizamos reunião por vídeo, troca de documentos digitais e assinaturas eletrônicas quando necessário."}},
      {"@type": "Question","name": "Como funcionam os honorários?","acceptedAnswer": {"@type": "Answer","text": "Os valores são definidos de forma transparente após análise do caso, seguindo critérios da OAB e a complexidade da demanda."}},
      {"@type": "Question","name": "Atuam fora de Brasília?","acceptedAnswer": {"@type": "Answer","text": "Atuamos majoritariamente em Brasília/DF, com parceiros para outras localidades quando aplicável."}}
    ]
  }
  </script>
</head>
<body>
  <a href="#hero" class="skip-link">Pular para o conteúdo</a>
  <header class="site-header">
    <div class="container flex items-center justify-between">
    <div class="brand"><img class="logo" src="/assets/img/Simbolo-1024x1024.png" alt="MN — Advogados Associados" /> MN — Advogados Associados</div>
      <nav class="nav" aria-label="Principal">
        <button class="nav-toggle" aria-expanded="false" aria-controls="menu">☰</button>
        <ul id="menu" class="menu">
          <li><a href="#sobre">Sobre</a></li>
          <li><a href="#areas-atendidas">Áreas Atendidas</a></li>
          <li><a href="#equipe">Equipe</a></li>
          <li><a href="#processo">Processo</a></li>
          <li><a href="#faq">FAQ</a></li>
          <li><a href="#contato" class="btn btn-primary">Contato</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <nav class="breadcrumbs" aria-label="Breadcrumb">
    <div class="container">
      <ol id="crumbs" class="crumbs">
      </ol>
    </div>
  </nav>

  <main id="hero" class="hero hero-bg reveal" style="--reveal-delay: 0ms">
    <!-- Carrossel de fundo do hero -->
    <div class="hero-slider" aria-hidden="true">
      <div class="hero-slide is-active" style="background-image: url('/assets/img/home-6.jpg');"></div>
      <div class="hero-slide" style="background-image: url('/assets/img/home-4.jpg');"></div>
      <div class="hero-slide" style="background-image: url('/assets/img/home-7.jpg');"></div>
    </div>
    <div class="container hero-inner">
      <div>
        <h1 class="mt-0">MN — Advogados Associados<br><span style="font-size: 0.8em; font-weight: 400; color: var(--text-muted);">Defesa moderna e eficiente em Consumidor, Trabalhista e Família</span></h1>
        <p>Atendimento transparente e humanizado, com orientação clara e estratégia orientada a resultados. Obtenha uma avaliação rápida e um plano de ação objetivo.</p>
        
        <div class="badges">
          <span class="badge badge-green"><span style="font-size: 1.1em;">🛡️</span> Sigilo Profissional Garantido</span>
          <span class="badge badge-blue"><span style="font-size: 1.1em;">💬</span> Atendimento Presencial e Online</span>
          <span class="badge badge-gold"><span style="font-size: 1.1em;">⚖️</span> 18+ Anos de Experiência</span>
        </div>
        
        <div class="ctas">
          <a class="btn btn-primary" href="#contato">Agende uma consulta</a>
          <a class="btn btn-outline" href="https://wa.me/5561982210515?text=Ol%C3%A1%2C%20gostaria%20de%20atendimento%20jur%C3%ADdico." target="_blank" rel="noopener">Fale no WhatsApp</a>
        </div>
      </div>
      <div>
        <div class="logo-hero-wrap">
          <img class="hero-img logo-hero" src="/assets/img/Vertical-Sem-Fundo-e1733925299103.png" alt="MN — Advogados (versão vertical)" decoding="async" fetchpriority="high" />
        </div>
      </div>
    </div>
  </main>

  <section id="sobre" class="section section-alt reveal" style="--reveal-delay: 80ms">
    <div class="container">
      <h2>Sobre o Escritório</h2>
      <p>O escritório MN — Advogados Associados, com sede em Brasília, é especializado em ações relacionadas ao Direito do Consumidor, Direito Trabalhista e Direito de Família, bem como nas demais ações cíveis.</p>
      <p>Atuamos de forma personalizada (presencial ou on-line), humanizada e estratégica, com foco no êxito da pretensão do cliente, mantendo sempre uma relação baseada na confiança e transparência.</p>
      <p class="text-muted">Observação: todas as informações prestadas pelo cliente permanecerão em total sigilo profissional, de acordo com o Código de Ética e Disciplina da Ordem dos Advogados do Brasil (OAB).</p>
      <div class="grid grid-3 mt-20">
        <div class="card"><h3>Valores</h3><p>Confiança e transparência, ética e respeito.</p></div>
        <div class="card"><h3>Diferencial</h3><p>Atendimento personalizado (presencial ou on-line), humanizado e estratégico.</p></div>
        <div class="card"><h3>Sede e Fundação</h3><p>Brasília • Atuação desde 2006, com reconhecimento na prática cível.</p></div>
      </div>
    </div>
  </section>

  <section id="faq" class="section faq reveal">
    <div class="container">
      <h2>Perguntas Frequentes</h2>
      <div class="faq-list mt-12">
        <details class="faq-item">
          <summary>Quais documentos preciso enviar? <span class="chevron">⌄</span></summary>
          <div class="content">
            Em geral: RG, CPF, comprovante de residência e documentos relacionados ao caso (contratos, notificações, comprovantes). Após a análise, indicamos a lista completa.
          </div>
        </details>
        <details class="faq-item">
          <summary>Quanto tempo leva para ter uma resposta inicial? <span class="chevron">⌄</span></summary>
          <div class="content">Normalmente respondemos em até 1 dia útil. Em casos urgentes, priorizamos o atendimento.</div>
        </details>
        <details class="faq-item">
          <summary>O atendimento pode ser online? <span class="chevron">⌄</span></summary>
          <div class="content">Sim. Realizamos reunião por vídeo, troca de documentos digitais e assinaturas eletrônicas quando necessário.</div>
        </details>
        <details class="faq-item">
          <summary>Como funcionam os honorários? <span class="chevron">⌄</span></summary>
          <div class="content">Os valores são definidos de forma transparente após análise do caso, seguindo critérios da OAB e a complexidade da demanda.</div>
        </details>
        <details class="faq-item">
          <summary>Atuam fora de Brasília? <span class="chevron">⌄</span></summary>
          <div class="content">Atuamos majoritariamente em Brasília/DF, com parceiros para outras localidades quando aplicável.</div>
        </details>
      </div>
    </div>
  </section>



  <section id="areas-atendidas" class="section reveal">
    <div class="container">
      <h2>Conheça Nossas Áreas Atendidas</h2>
      <div class="grid grid-3 mt-12">
        <a class="card" href="#contato" aria-label="Cobranças ilegais em financiamentos de automóveis">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#car"/></svg> Cobranças ilegais em financiamentos de automóveis</h3>
          <p>Recupere valores e elimine tarifas indevidas.</p>
        </a>
        <a class="card" href="#contato" aria-label="Parcelas em atraso com risco de busca e apreensão">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#hourglass"/></svg> Parcelas em atraso com risco de busca e apreensão</h3>
          <p>Aja preventivamente para evitar perdas e renegociar.</p>
        </a>
        <a class="card" href="#contato" aria-label="Ações de indenização por danos morais">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#gavel"/></svg> Ações de indenização por danos morais</h3>
          <p>Defenda seus direitos e busque reparação adequada.</p>
        </a>
        <a class="card" href="#contato" aria-label="Nome negativado indevidamente (SPC/Serasa)">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#ban"/></svg> Nome negativado indevidamente (SPC/Serasa)</h3>
          <p>Limpe seu nome e busque indenização.</p>
        </a>
        <a class="card" href="#contato" aria-label="Cobrança indevida do ITBI">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#house"/></svg> Cobrança indevida do ITBI</h3>
          <p>Garanta a alíquota correta e restituição quando aplicável.</p>
        </a>
        <a class="card" href="#contato" aria-label="Atraso na entrega de obra de imóvel">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#crane"/></svg> Atraso na entrega de obra de imóvel</h3>
          <p>Exija multa, aluguel social ou devolução conforme o caso.</p>
        </a>
        <a class="card" href="#contato" aria-label="Golpe do empréstimo consignado">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#warning"/></svg> Golpe do empréstimo consignado</h3>
          <p>Anule contratos fraudulentos e recupere prejuízos.</p>
        </a>
        <a class="card" href="#contato" aria-label="Problemas com voos, bagagens e pacotes turísticos">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#plane"/></svg> Problemas com voos, bagagens e pacotes turísticos</h3>
          <p>Receba compensações por cancelamentos e extravio.</p>
        </a>
        <a class="card" href="#contato" aria-label="Compra não recebida">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#box"/></svg> Compra não recebida</h3>
          <p>Faça valer seus direitos de entrega ou reembolso.</p>
        </a>
        <a class="card" href="#contato" aria-label="Produto com defeito ou serviço prestado de forma incorreta">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#tools"/></svg> Produto com defeito ou serviço prestado de forma incorreta</h3>
          <p>Troca, reparo ou dinheiro de volta — sem enrolação.</p>
        </a>
        <a class="card" href="#contato" aria-label="Problemas com Plano de Saúde">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#health"/></svg> Problemas com Plano de Saúde</h3>
          <p>Conteste negativas de cobertura e reajustes abusivos.</p>
        </a>
        <a class="card" href="#contato" aria-label="Problemas com Bancos e Instituições Financeiras">
          <h3><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#bank"/></svg> Problemas com Bancos e Instituições Financeiras</h3>
          <p>Corte tarifas indevidas e responsabilize fraudes.</p>
        </a>
      </div>
      <p class="text-muted mt-12">Cada caso é analisado individualmente, de acordo com provas e circunstâncias.</p>
    </div>
  </section>

  <section id="equipe" class="section reveal">
    <div class="container">
      <h2>Equipe</h2>
      <div class="team-grid">
        <article class="card team-card">
          <img src="/assets/img/ITALO.jpeg" alt="Ítalo Antunes da Nóbrega — Advogado Consultor" loading="lazy" decoding="async" />
          <h3>Ítalo Antunes da Nóbrega</h3>
          <p class="text-muted">Advogado Consultor</p>
          <p>Graduado pelo UniCEUB (2006) e pós-graduado em Consumidor, Público, Civil e Processual Civil. 23+ anos de experiência, mais de 4.000 processos conduzidos. Professor universitário (Civil e Processual Civil). Membro da Comissão de Direito Securitário da OAB/DF. Comendador da Ordem do Mérito de Brasília; Medalhas Mérito Alvorada e Segurança Pública.</p>
        </article>
        <article class="card team-card">
          <img src="/assets/img/BRUNO.jpeg" alt="Bruno Magalhães Mansur — Advogado (OAB-DF)" loading="lazy" decoding="async" />
          <h3>Bruno Magalhães Mansur</h3>
          <p class="text-muted">Advogado</p>
          <p>Graduado em Direito pelo UniPROCESSUS. Pós-graduando em Previdenciário, Civil e Processual Civil. Especialista em Direito Civil e do Consumidor; atuação em Família, Previdenciário e Tributário. Soluções jurídicas seguras e eficientes em processos judiciais e extrajudiciais.</p>
        </article>
        <article class="card team-card">
          <img src="/assets/img/BRUNA.jpeg" alt="Bruna Virgínia Medeiros Machado — Advogada" loading="lazy" decoding="async" />
          <h3>Bruna Virgínia Medeiros Machado</h3>
          <p class="text-muted">Advogada</p>
          <p>Graduada e pós-graduada pelo UniCEUB em Consumidor, Trabalho e Previdenciário. Especialista em Trabalho, Civil e Previdenciário, com ampla experiência no contencioso e consultoria. Atuação em todas as instâncias, com destaque em peças, recursos e sustentações orais. Associada: MN — Advogados Associados e NÓBREGA Advocacia.</p>
        </article>
        <article class="card team-card">
          <img src="/assets/img/DAVID.jpeg" alt="David Mansur — Perito Consultor Técnico (Cível e Criminal)" loading="lazy" decoding="async" />
          <h3>David Mansur</h3>
          <p class="text-muted">Perito Consultor Técnico — Cível e Criminal</p>
          <p>Graduado em Ciências Exatas (Estatística, Matemática e Física) pela UnB; bacharelando em Direito. 1º colocado no concurso para Perito Criminal da PCDF (1993). Medalha de Honra ao Mérito Presidente JK. Professor de cursos de perícia na ESM/MPU, PCDF e SEE/DF. Perito Criminal Oficial (Classe Especial) do Instituto de Criminalística da PCDF por 20 anos.</p>
        </article>
      </div>
    </div>
  </section>

  

  

  

  <section id="processo" class="section section-alt reveal">
    <div class="container">
      <h2>Como funciona</h2>
      <div class="steps mt-12">
        <div class="step"><div class="number">1. Contato</div><p>Captação inicial por formulário, WhatsApp ou telefone.</p></div>
        <div class="step"><div class="number">2. Análise</div><p>Entendimento do caso e documentação necessária.</p></div>
        <div class="step"><div class="number">3. Proposta</div><p>Estratégia e condições de atuação.</p></div>
        <div class="step"><div class="number">4. Acompanhamento</div><p>Execução com transparência e atualizações.</p></div>
      </div>
    </div>
  </section>

  

  <section id="contato" class="section contact reveal">
    <div class="container">
      <h2>Solicite Informações</h2>
      <p>Envie seus dados e retornaremos rapidamente para orientar o melhor caminho.</p>
      <form class="contact-form" method="post" action="/contact.php">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES) ?>" />
        <div class="form-grid">
          <label>Nome<input type="text" name="nome" required /></label>
          <label>E-mail<input type="email" name="email" required /></label>
          <label>Telefone<input type="tel" name="telefone" required /></label>
          <label>Área de interesse
            <select name="area" required>
              <option value="">Selecione…</option>
              <option>Consumidor</option>
              <option>Trabalhista</option>
              <option>Família</option>
              <option>Tributário</option>
              <option>Cível</option>
            </select>
          </label>
          <label class="full">Mensagem<textarea name="mensagem" rows="4" required></textarea></label>
        </div>
        <div class="form-actions">
          <button class="btn btn-primary" type="submit">Enviar</button>
        </div>
        <div class="contact-info">
          <div class="info-grid">
            <div>
              <h4>Contato</h4>
              <ul class="contact-lines">
                <li class="contact-line"><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#phone"/></svg> <span><a href="tel:+5561982210515">(61) 98221-0515</a></span></li>
                <li class="contact-line"><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#mail"/></svg> <span><a href="mailto:contato@advogadosmn.com.br">contato@advogadosmn.com.br</a></span></li>
              </ul>
            </div>
            <div>
              <h4>Horário de Atendimento</h4>
              <ul class="contact-lines">
                <li class="contact-line"><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#clock"/></svg> <span>Segunda a Sexta: 8h às 18h</span></li>
                <li class="contact-line"><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#clock"/></svg> <span>Sábado: 8h às 12h</span></li>
                <li class="contact-line"><span style="color: var(--text-muted);">Atendimento presencial e online</span></li>
              </ul>
            </div>
            <div>
              <h4>Localização</h4>
              <ul class="contact-lines">
                <li class="contact-line"><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#map-pin"/></svg> <span>Brasília - DF</span></li>
                <li class="contact-line"><svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#map-pin"/></svg> <span><a class="map-link" href="https://www.google.com/maps/search/?api=1&query=Bras%C3%ADlia%20-%20DF" target="_blank" rel="noopener">Ver no Google Maps</a></span></li>
              </ul>
            </div>
          </div>
          <div class="contact-actions">
            <a class="btn btn-whatsapp" href="https://wa.me/5561982210515?text=Ol%C3%A1%2C%20gostaria%20de%20agendar%20uma%20consulta." target="_blank" rel="noopener">
              <svg class="icon-svg" aria-hidden="true"><use href="/assets/img/icons.svg#phone"/></svg>
              Agendar consulta no WhatsApp
            </a>
          </div>
        </div>
      </form>
      <div class="mt-20">
        <iframe title="Mapa do escritório - MN Advogados Associados em Brasília" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d61200.69!2d-47.8826!3d-15.7942!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x935a3d18df9ae275%3A0x738470e469754a24!2sBras%C3%ADlia%2C%20DF!5e0!3m2!1spt!2sbr!4v1" width="100%" height="300" style="border:0; border-radius: 12px;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </section>

  <footer class="site-footer"></footer>

  <!-- Botão flutuante de WhatsApp -->
  <a class="whatsapp-float" href="https://wa.me/5561982210515?text=Ol%C3%A1%2C%20gostaria%20de%20atendimento%20jur%C3%ADdico." target="_blank" rel="noopener" aria-label="Fale conosco no WhatsApp">
    💬 <span class="sr-only">WhatsApp</span>
  </a>
</body>
</html>