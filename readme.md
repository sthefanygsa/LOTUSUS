# LótuSUS

Aplicação web voltada ao apoio informacional em saúde, com foco em educação, navegação direta e um canal de consulta apoiado por inteligência artificial. O projeto foi estruturado para funcionar no computador e no celular, mantendo a integração com a API do Gemini fora do front-end por meio de scripts PHP.

## A ideia e o problema

Muitas pessoas buscam informações sobre saúde feminina, direitos reprodutivos, gestação, prevenção e ciclo menstrual em páginas fragmentadas, cheias de anúncios ou com linguagem difícil de acompanhar no celular. Ao mesmo tempo, projetos rápidos de hackathon costumam misturar lógica de IA diretamente no JavaScript do navegador, o que expõe chaves e dificulta a manutenção.

O LótuSUS reúne conteúdos temáticos em páginas HTML simples e conecta o tira-dúvidas a um backend em PHP, permitindo publicar a aplicação em hospedagem compartilhada tradicional sem abrir mão de uma separação básica de responsabilidades.

## O que o projeto soluciona

- Centraliza temas recorrentes em rotas diretas, evitando que o usuário precise garimpar orientações básicas em vários sites.
- Protege a configuração da API do Gemini no servidor (`config-ia.php` e `perguntar.php`), em vez de embutir credenciais no código enviado ao navegador.
- Mantém o front-end leve para abrir em redes móveis e em telas menores durante apresentações ou consultas do dia a dia.

## Funcionalidades

- Página inicial (`index.html`): porta de entrada com identidade visual (`logo.png`) e acesso às áreas do projeto.
- Direitos (`direitos.html`): seção informativa dedicada a direitos em saúde.
- Gestação (`gestacao.html`): conteúdos e orientações voltados ao acompanhamento gestacional.
- Menstruação (`menstruacao.html`): informações sobre ciclo menstrual e cuidados relacionados.
- Prevenção (`prevencao.html`): conteúdos educativos sobre prevenção em saúde.
- Sobre (`sobre.html`): contexto institucional e apresentação do projeto.
- Consulta com IA (`perguntar.php` + `config-ia.php`): recebimento de perguntas no servidor, leitura da configuração da API do Gemini e devolução da resposta para a interface.

## Tecnologias utilizadas

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![Gemini API](https://img.shields.io/badge/Gemini%20API-8E75B2?style=flat-square&logo=googlegemini&logoColor=white)

- HTML5: estrutura semântica das páginas temáticas e da navegação principal.
- CSS3: estilização, layout responsivo e ajustes visuais (como cabeçalho e logotipo).
- JavaScript: interatividade no navegador e comunicação assíncrona com o endpoint PHP.
- PHP: processamento no servidor em `perguntar.php` e centralização de parâmetros em `config-ia.php`.
- API do Gemini: geração de respostas textuais para o fluxo de tira-dúvidas a partir do backend.
- Hospedagem cPanel / `public_html`: publicação tradicional em servidor web com suporte a PHP.

## Estrutura de pastas

```text
LOTUS/
├── .gitignore
├── config-ia.php
├── direitos.html
├── gestacao.html
├── index.html
├── logo.png
├── menstruacao.html
├── perguntar.php
├── prevencao.html
├── README.md
└── sobre.html