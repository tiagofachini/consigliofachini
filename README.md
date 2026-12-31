# consigliofachini.com.br

Site estático do escritório Consiglio Fachini (versão para validação).

- `index.html`: página única (Diferenciais, Quem somos, Serviços, Contato), CSS inline, sem dependências.
- `contato.php`: envio do formulário por e-mail via `mail()` da hospedagem (sem senhas no código).
- `robots.txt`, `sitemap.xml`, `llms.txt`: SEO e visibilidade para assistentes de IA.
- `.htaccess`: compressão, cache e cabeçalhos de segurança.

Deploy: Hostinger, via Git (cada push na branch configurada publica o site).

## Artigos (blog)

A área `/artigos/` já existe, mas está **oculta**: o `.htaccess` responde 404 e o item do menu está comentado.

Para publicar o primeiro artigo:

1. Copie `_modelos/artigo.html` para `artigos/<slug>/index.html` e preencha.
2. Em `artigos/index.html`, troque o aviso "Em breve" pelo card do artigo (o modelo do card está comentado no arquivo).
3. No `.htaccess`, apague a linha `RedirectMatch 404 ^/artigos(/.*)?$` e o comentário acima dela.
4. Em `index.html`, descomente `<li><a href="/artigos/">Artigos</a></li>` no menu.
5. Adicione `/artigos/` e a URL do artigo em `sitemap.xml`, e uma linha em `llms.txt`.

Estilos de todas as páginas ficam em `css/site.css` (ao alterar, aumente o número em `?v=` nos `<link>` de todas as páginas).
