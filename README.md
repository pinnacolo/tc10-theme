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
   - **Aparência → c10to starter content → Import starter content**: cria a home, os 10 cases do wireframe e as configurações, com os textos do Figma e do portfólio.
   - Apague o post de exemplo “Olá, mundo!”, senão ele aparece em Insights.
4. Em **c10to settings**, preencha o e-mail que recebe os formulários.

## Onde se edita cada coisa

| O quê | Onde |
| --- | --- |
| Textos e imagens da home | **Páginas → Home** (abas Hero, Why partner with us, Expertise, Statement, International, About us, Clients, Insights) |
| Cases | **Cases** (aba Intro: cliente, serviço, vídeo/imagem principal; aba Story: seções de texto, pares de imagens, destaque e resultados; aba Next up) |
| Imagem do card do case | **Imagem destacada** do case (se vazia, usa a imagem principal) |
| Ordem dos cases | Campo **Ordem** do case (menor primeiro) |
| Textos da página Cases, contato, newsletter, aviso legal | **c10to settings** |
| Menu principal e menu “Explore” do rodapé | **Aparência → Menus** (sem menu, o tema mostra os links do wireframe) |
| Política de privacidade | **Configurações → Privacidade** |
| Artigos de Insights | **Posts** (os 3 mais recentes aparecem na home) |

A numeração dos argumentos (01, 02…) é automática. Expertise, Statement e International continuam a sequência.

Enquanto um espaço de imagem estiver vazio, aparece um bloco cinza com o nome da imagem, como no wireframe.

Vídeos: cada espaço de mídia aceita imagem, arquivo de vídeo (MP4/WebM, toca sem som em loop) ou link do YouTube/Vimeo (o player é carregado em modo de privacidade).

## SEO, GEO e AEO

O tema já cuida da parte técnica, sem plugin:

- **Meta description** em cada página. Vem do campo "Search & sharing" da Home e de cada case; quando ele está vazio, é montada a partir do conteúdo.
- **Prévia de link** (Open Graph): título, descrição e imagem ao compartilhar no LinkedIn, WhatsApp etc. Sem imagem escolhida, usa `assets/img/og-default.png`.
- **Dados estruturados** (schema.org): a organização (nome, outros nomes, descrição, área atendida, especialidades, perfis oficiais), cada case como trabalho criativo com cliente e serviço, a trilha Home › Cases › case e o FAQ.
- **Sitemap** em `/wp-sitemap.xml`, sem expor os nomes de usuário.

O que fica com a equipe:

- **c10to settings → Search & AI**: nome oficial, outros nomes, descrição da organização, área atendida e os links dos perfis oficiais (LinkedIn, Instagram, Clutch…).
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

O contato e a newsletter enviam e-mail pelo `wp_mail()` para o endereço de **c10to settings** e guardam uma cópia em **Mensagens** no painel, com o status do envio (entregue ao servidor ou falhou, com o erro). Assim nenhum contato se perde se o e-mail não chegar.

Para o e-mail chegar de fato, o site precisa enviar por SMTP com uma caixa de e-mail real: instale o plugin gratuito **FluentSMTP** (ou WP Mail SMTP), conecte a caixa (Hostinger: `smtp.hostinger.com`, porta 465, SSL; ou Gmail/Google Workspace com senha de app) e use o e-mail de teste do plugin. O remetente deve ser o próprio e-mail dessa caixa.

## Versões e como voltar atrás

- **Código**: a versão original, feita a partir do Figma, está guardada na branch `v1-figma` do GitHub. Para voltar a ela, na Hostinger → Git, troque a branch de `main` para `v1-figma` e reimplante. Para retomar a versão atual, volte para `main`.
- **Textos**: em **Aparência → c10to starter content → Campaign update**, o botão "Apply campaign update" guarda os textos atuais antes de trocar. O botão "Restore texts saved on…" devolve exatamente o que havia antes.
- **Segurança extra**: antes de qualquer mudança grande, gere um backup em hPanel → Backups.

## Desenvolvimento

- `acf-json/`: grupos de campos do SCF. Quando um grupo é editado no painel, o SCF grava a mudança nesta pasta. Num servidor com deploy pelo Git, faça as mudanças de campos no repositório, não no painel.
- `assets/css/main.css`: estilos. Os tokens (cores, tamanhos, espaçamentos) estão no topo, em `:root`.
- `assets/img/`: logos oficiais em SVG.
- `inc/starter-content.php`: o conteúdo inicial. Pode rodar de novo: só preenche campos vazios.
