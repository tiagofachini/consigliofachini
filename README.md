# consigliofachini.com.br

Site estático do escritório Consiglio Fachini (versão para validação).

- `index.html`: página única (Diferenciais, Quem somos, Serviços, Contato), CSS inline, sem dependências.
- `contato.php`: envio do formulário por e-mail via `mail()` da hospedagem (sem senhas no código).
- `robots.txt`, `sitemap.xml`, `llms.txt`: SEO e visibilidade para assistentes de IA.
- `.htaccess`: compressão, cache e cabeçalhos de segurança.

Deploy: Hostinger, via Git (cada push na branch configurada publica o site).
