# c10to — tema WordPress

Tema próprio do site da c10to (Touch & Camisa 10 — Creative Business Collective), feito a partir do wireframe do Figma (`c10to.fig`) e da aplicação da marca C10TO.

- Sem page builder, sem etapa de build: PHP, CSS e um JS pequeno.
- Fonte Inter hospedada no próprio site (sem chamadas ao Google, o que facilita a conformidade com o RGPD).
- Conteúdo editável com o plugin gratuito **Secure Custom Fields** (SCF).
- Pronto para tradução com o **Polylang** (gratuito), que só precisa ser instalado quando os idiomas forem definidos.

## Instalação na Hostinger

1. Instale o WordPress no domínio (ou num subdomínio de teste).
2. No hPanel → **Avançado → Git**, conecte este repositório (`pinnacolo/tc10-theme`, branch `main`) com a pasta de destino **`public_html/wp-content/themes/tc10`**. Não use a raiz `public_html`, porque o deploy sobrescreveria o WordPress.
3. No painel do WordPress:
   - **Plugins → Adicionar novo**: instale e ative o **Secure Custom Fields**. Não instale o ACF, porque os dois não funcionam juntos.
   - **Aparência → Temas**: ative o **c10to**.
   - **Configurações → Links permanentes**: escolha **Nome do post** e salve.
   - **Aparência → c10to starter content → Import starter content**: cria a home, os 10 cases do wireframe, as 8 páginas de Expertise, a página Our team e as configurações, com os textos do Figma e do portfólio.
   - Apague o post de exemplo “Olá, mundo!”, senão ele aparece em Insights.
4. Em **c10to settings**, preencha o e-mail que recebe os formulários.

## Onde se edita cada coisa

| O quê | Onde |
| --- | --- |
| Textos e imagens da home | **Páginas → Home** (abas Hero, Why partner with us, Expertise, Statement, International, About us, Clients, Insights). Em About us, o campo do link “Meet the team →” leva à página Our team |
| Cases | **Cases** (aba Intro: cliente, serviço, vídeo/imagem principal; aba Story: seções de texto, pares de imagens, destaque e resultados; aba Next up) |
| Imagem do card do case | **Imagem destacada** do case (se vazia, usa a imagem principal) |
| Ordem dos cases | Campo **Ordem** do case (menor primeiro) |
| Páginas de Expertise (`/expertise/branding/` etc.) | **Expertise** (abas Opening, Point of view, What we do, Selected work, Connected expertise). O case em destaque e as duas páginas relacionadas são escolhidos na própria página. Título, texto e imagens do destaque vêm do case escolhido (resumo, mídia principal e o primeiro par de imagens); os campos da Expertise só são preenchidos quando aquela página deve mostrar outro ângulo do trabalho |
| Página Our team | **Páginas → Our team** (modelo "Our team"): abertura, perfis (foto, nome, cargo, bio, LinkedIn) e "Working together" |
| Ícones de redes sociais do rodapé | **c10to settings → Social media** (rede + link; sem link preenchido, os ícones não aparecem) |
| Textos da página Cases, contato, newsletter, aviso legal | **c10to settings** |
| Menu principal e menu “Explore” do rodapé | **Aparência → Menus** (sem menu, o tema mostra os links do wireframe, com Our team no topo, no menu mobile e no rodapé. Com um menu escolhido, inclua Our team nele) |
| Links dos blocos de Expertise da home | **Páginas → Home → Expertise**, campo **Link** de cada item (a importação liga cada um à página de mesmo nome) |
| Política de privacidade | **Configurações → Privacidade** |
| Artigos de Insights | **Posts** (os 3 mais recentes aparecem na home) |

A numeração dos argumentos (01, 02…) é automática. Expertise, Statement e International continuam a sequência.

Enquanto um espaço de imagem estiver vazio, aparece um bloco cinza com o nome da imagem, como no wireframe.

Vídeos: cada espaço de mídia aceita imagem, arquivo de vídeo (MP4/WebM, toca sem som em loop) ou link do YouTube/Vimeo (o player é carregado em modo de privacidade).

## Cookies (RGPD)

O aviso de cookies é do próprio tema, com a biblioteca open source **CookieConsent v3** (MIT, em `assets/vendor/cookieconsent/`, não editar). O visual do c10to fica em `assets/css/consent.css` e a configuração e os textos em `inc/consent.php`.

- Na primeira visita aparece uma faixa na parte de baixo, com a página escurecida atrás: logo, texto, **Cookie settings**, **Reject all**, **Accept all** e um **X** (que equivale a Reject all). Em **Cookie settings** abre a janela de preferências, com "Always active" nos necessários e **Confirm my choices**. A escolha fica guardada por 6 meses no cookie `cc_cookie`.
- **Vídeos do YouTube/Vimeo** só carregam depois do consentimento (categoria "Embedded videos"). Antes disso, o espaço mostra um aviso com **Play video**.
- O link **Cookie settings** no rodapé reabre as preferências a qualquer momento.
- O aviso traz o link da **Política de privacidade** (Configurações → Privacidade). Ela precisa descrever esses cookies.
- **Para adicionar Analytics ou outro script**: imprima o script como `<script type="text/plain" data-category="analytics">…</script>` e inclua a categoria com o filtro `tc10_consent_categories` (exemplo em `inc/consent.php`). Depois, aumente `TC10_CONSENT_REVISION` para que todos respondam de novo.
- Os textos estão em inglês e passam pelo arquivo de tradução do tema (Polylang, quando os idiomas forem definidos).

## Links permanentes

Se /cases/ ou as páginas de case derem "não encontrado", o tema agora regrava os endereços sozinho na visita seguinte. Se ainda assim acontecer, **Configurações → Links permanentes → Salvar** resolve (foi o que aconteceu em 10/12/2026, depois da troca de domínio).

## SEO, GEO e AEO

O tema já cuida da parte técnica, sem plugin:

- **Meta description** em cada página. Vem do campo "Search & sharing" da Home e de cada case; quando ele está vazio, é montada a partir do conteúdo.
- **Prévia de link** (Open Graph): título, descrição e imagem ao compartilhar no LinkedIn, WhatsApp etc. Sem imagem escolhida, usa `assets/img/og-default.png`.
- **Dados estruturados** (schema.org): a organização (nome, outros nomes, descrição, área atendida, especialidades, perfis oficiais), cada case como trabalho criativo com cliente e serviço, a trilha Home › Cases › case e o FAQ.
- **Sitemap** em `/wp-sitemap.xml`, sem expor os nomes de usuário.

O que fica com a equipe:

- **c10to settings → Search & AI**: nome oficial, outros nomes, descrição da organização, área atendida e os links dos perfis oficiais (LinkedIn, Instagram, Clutch…). Os links de **Social media** entram nessa lista automaticamente.
- **Home → FAQ**: perguntas e respostas que um cliente europeu faria. Responda logo na primeira frase. A seção só aparece quando tiver perguntas.
- **Lançamento**: desmarque "Evitar que mecanismos de busca indexem este site" em Configurações → Leitura.

Se um plugin de SEO (Yoast, Rank Math, SEOPress ou AIOSEO) for instalado, o tema deixa as tags por conta dele e mantém só os dados estruturados do FAQ.

## Idiomas (Polylang)

O site está em inglês. Quando os idiomas forem definidos:

1. Instale o **Polylang** (gratuito) e adicione os idiomas, com o inglês como padrão.
2. Em **Idiomas → Configurações → URL**, deixe o idioma padrão **sem prefixo**, para os links atuais continuarem funcionando.
3. Traduza a Home e cada case pelo botão “+” da lista. Cada tradução tem os seus próprios campos.
4. Os textos de **c10to settings** aparecem em **Idiomas → Traduções**.
5. Os textos fixos do tema (botões, rótulos) estão em `languages/tc10.pot`. Gere os arquivos `.po`/`.mo` (por exemplo `tc10-es_ES.po`) com o Poedit e coloque-os em `languages/`.

## Formulários

O contato e a newsletter enviam e-mail pelo `wp_mail()` para o endereço de **c10to settings**. Nada fica gravado no banco de dados. Se os e-mails não chegarem, crie uma conta de e-mail do domínio na Hostinger e configure o envio por SMTP (por exemplo com o plugin gratuito WP Mail SMTP).

**Anti-spam**: além do campo invisível e do limite de 5 envios por hora, os dois formulários usam o Cloudflare Turnstile quando **c10to settings** tem a Site key e a Secret key. Sem as chaves, o Turnstile fica desligado.

## Versões e como voltar atrás

- **Código**: a versão original, feita a partir do Figma, está guardada na branch `v1-figma` do GitHub. Para voltar a ela, na Hostinger → Git, troque a branch de `main` para `v1-figma` e reimplante. Para retomar a versão atual, volte para `main`.
- **Textos**: em **Aparência → c10to starter content → Campaign update**, o botão "Apply campaign update" guarda os textos atuais antes de trocar. O botão "Restore texts saved on…" devolve exatamente o que havia antes.
- **Segurança extra**: antes de qualquer mudança grande, gere um backup em hPanel → Backups.

## Desenvolvimento

- `acf-json/`: grupos de campos do SCF. Quando um grupo é editado no painel, o SCF grava a mudança nesta pasta. Num servidor com deploy pelo Git, faça as mudanças de campos no repositório, não no painel.
- `assets/css/main.css`: estilos. Os tokens (cores, tamanhos, espaçamentos) estão no topo, em `:root`.
- `assets/img/`: logos oficiais em SVG.
- `inc/starter-content.php`: o conteúdo inicial. Pode rodar de novo: só preenche campos vazios.
