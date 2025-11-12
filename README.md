# MN — Landing Page (Advocacia)

Arquivos e estrutura:

- index.php — página one-page com âncoras e conteúdo: Hero, Sobre, Áreas, Equipe, Depoimentos, Processo, Blog, Contato e Rodapé.
- index.html — versão estática para preview sem PHP.
- styles.css — estilos modernos (paleta sóbria: azul escuro, cinza, branco e destaque dourado), utilitários Flex/Grid, tipografia, animações sutis.
- scripts.js — JavaScript leve: navegação, smooth scroll, scroll reveal (IntersectionObserver), scroll spy e validação básica do formulário.
- contact.php — backend PHP para o formulário: CSRF, sanitização, validação, opcional reCAPTCHA, salvamento em CSV/JSON, envio de e-mail.
- assets/img/favicon.svg — ícone simples na paleta marinho+ouro.
- storage/ — pasta para salvar envios (CSV/JSON).

Requisitos atendidos:

- Semântica: uso de header/nav/main/section/footer, alt em imagens, labels em inputs.
- SEO: title, meta description, viewport, Open Graph e JSON-LD (LegalService).
- Acessibilidade: foco visível, textos alternativos, contraste elevado.
- Responsividade: mobile-first com breakpoints comuns (≤480px, 481–768px, 769–1024px, >1024px).
- Segurança: tokens CSRF simples, sanitização e validação no PHP.
- Performance: lazy-load em imagens, CSS/JS leve, pronto para minificação.

Instalação:

1) No Windows, instale PHP (https://windows.php.net/download) e rode:

```
php -S localhost:8000 -t public
```

Alternativa para preview de UI sem PHP:

```
python -m http.server 8000 --directory public
```

2) Crie a pasta `public/storage` com permissão de escrita:

```
mkdir public/storage
```

3) Configure o e-mail no `public/contact.php`:

```php
$destinatario = 'contato@advogadosmn.com.br'; // altere para o e-mail do escritório
```

4) (Opcional) Ative reCAPTCHA v2/v3 e PHPMailer:

- reCAPTCHA: defina `$usarRecaptcha = true` e a `$recaptchaSecret`, inclua o script do Google no index.php.
- PHPMailer/SMTP: instale via Composer e configure host, porta, usuário e senha.

Uso:

- Abra `http://localhost:8000/` e valide a navegação por âncoras e responsividade.
- Envie o formulário; os dados serão salvos em `public/storage/contatos.csv` e `public/storage/contatos.json`.

Screenshots:

- Adicione capturas em `public/screenshots/desktop.png` e `public/screenshots/mobile.png` para documentação.