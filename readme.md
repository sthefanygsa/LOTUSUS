# LótuSUS

![Versão](https://img.shields.io/badge/versão-1.0.0-d86c8c?style=flat-square)
![Status](https://img.shields.io/badge/status-em%20produção-2ea44f?style=flat-square)
![Deploy Frontend](https://img.shields.io/badge/HostGator-2D68C4?style=flat-square&logo=hostgator&logoColor=white)
![Deploy API](https://img.shields.io/badge/Vercel-000000?style=flat-square&logo=vercel&logoColor=white)

> **Florescer com informação.** Plataforma web educativa e anônima de apoio em saúde sexual, reprodutiva e direitos da adolescência, baseada nos protocolos do Ministério da Saúde / SUS e do ECA.

🔗 **Acesse o projeto em produção:** [https://lotusus.com.br](https://lotusus.com.br)  
⚙️ **Repositório da API (serverless):** [sthefanygsa/LOTUSUS-API](https://github.com/sthefanygsa/LOTUSUS-API)

---

## Sobre o projeto

A flor de lótus simboliza o florescimento e o crescimento que nascem da clareza. O **LótuSUS** representa adolescentes e jovens mulheres desabrochando com conhecimento confiável, autonomia e cuidado com o próprio corpo.

### O problema e o que o LótuSUS soluciona

A desinformação e o tabu sobre menstruação e saúde sexual geram evasão escolar, diagnósticos tardios de doenças como endometriose e gravidez não planejada na adolescência — o que sobrecarrega o SUS com pré-natais de risco.

Nosso site não incentiva; ele usa **privacidade** e **linguagem jovem** para levar o adolescente da dúvida até a prevenção segura na Unidade Básica de Saúde (UBS).

### Pilares do LótuSUS

- **Privacidade e acolhimento:** linguagem jovem, sem julgamentos e com botão de **Saída Rápida (ESC)** para que ninguém tenha medo de tirar dúvidas.
- **Do tabu à prevenção:** combate a desinformação que atrasa diagnósticos e causa evasão escolar.
- **Ponte para o SUS:** orienta o adolescente a buscar atendimento gratuito, sigiloso e seguro na Unidade Básica de Saúde (UBS).
- **Informação segura:** todo o conteúdo segue diretrizes do Ministério da Saúde e os direitos assegurados pelo Estatuto da Criança e do Adolescente (ECA).

---

## Arquitetura e hospedagem

Para garantir estabilidade, desempenho e segurança da chave da API, o projeto utiliza uma arquitetura separada entre front-end e back-end de IA:

- **Front-end (HostGator):** as páginas HTML, CSS e JavaScript estão hospedadas em servidor tradicional via cPanel (`public_html`) no domínio `lotusus.com.br`.
- **API de IA (Vercel):** o endpoint do tira-dúvidas com inteligência artificial roda em uma função serverless dedicada em Node.js na Vercel (`lotusus-api.vercel.app/api/perguntar`), mantendo a chave `GEMINI_API_KEY` protegida em variáveis de ambiente e com CORS restrito ao domínio oficial.
- **Legado PHP:** o repositório ainda mantém os arquivos `perguntar.php` e `config-ia.php` da arquitetura inicial, mas em produção o `fetch` da interface consome diretamente a rota serverless na Vercel.

---

## O que cada página faz

| Página | Arquivo | O que você encontra |
| :--- | :--- | :--- |
| **Início** | `index.html` | Página principal com identidade visual, botão de saída rápida (ESC), tira-dúvidas anônimo com IA, perguntas rápidas frequentes e navegação para os temas. |
| **Menstruação** | `menstruacao.html` | Conteúdo educativo sobre ciclo menstrual, cólicas, sinais de alerta e acesso gratuito a absorventes pelo Programa Dignidade Menstrual. |
| **Prevenção** | `prevencao.html` | Informações sobre prevenção combinada, ISTs, métodos contraceptivos e orientação para buscar atendimento seguro na UBS. |
| **Gestação** | `gestacao.html` | Orientações sobre suspeita de gravidez, pré-natal pelo SUS, direitos da gestante estudante e canais oficiais de acolhimento. |
| **Direitos** | `direitos.html` | Explicação clara dos direitos garantidos pelo ECA, atendimento sigiloso a adolescentes na rede pública e proteção em situações de vulnerabilidade. |
| **Sobre** | `sobre.html` | Apresentação do propósito do LótuSUS, referências oficiais utilizadas e visão de impacto social do projeto. |

---

## Tecnologias e ferramentas

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind%20CSS-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Node.js](https://img.shields.io/badge/Node.js-339933?style=flat-square&logo=nodedotjs&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![Gemini API](https://img.shields.io/badge/Gemini%20API-8E75B2?style=flat-square&logo=googlegemini&logoColor=white)
![Vercel](https://img.shields.io/badge/Vercel-000000?style=flat-square&logo=vercel&logoColor=white)
![HostGator](https://img.shields.io/badge/HostGator-2D68C4?style=flat-square&logo=hostgator&logoColor=white)
![Git](https://img.shields.io/badge/Git-F05032?style=flat-square&logo=git&logoColor=white)

- **HTML5 & CSS3 / Tailwind CSS:** estrutura semântica, responsividade para celular e computador e identidade visual do projeto.
- **JavaScript:** interatividade, botão de saída rápida (ESC), perguntas rápidas e integração assíncrona (`fetch`) com a API de IA.
- **Node.js (Vercel Serverless) & Gemini API:** processamento seguro das perguntas do tira-dúvidas no repositório [`LOTUSUS-API`](https://github.com/sthefanygsa/LOTUSUS-API).
- **PHP:** estrutura de back-end inicial (`perguntar.php` e `config-ia.php`) utilizada na primeira versão em hospedagem compartilhada.
- **HostGator (cPanel) & Vercel:** hospedagem do site principal e do endpoint serverless da IA, respectivamente.

---

## Estrutura de pastas

```text
LOTUS/
├── .gitignore
├── config-ia.php       # Configuração da versão inicial em PHP
├── direitos.html       # Direitos do adolescente e ECA
├── gestacao.html       # Orientações sobre gestação e pré-natal
├── index.html          # Página inicial e tira-dúvidas com IA
├── logo.png            # Identidade visual do LótuSUS
├── menstruacao.html    # Ciclo menstrual e Dignidade Menstrual
├── perguntar.php       # Endpoint legado em PHP
├── prevencao.html      # Prevenção combinada e ISTs
├── README.md           # Documentação do projeto
└── sobre.html          # Propósito e referências do projeto
```

*(O endpoint serverless da IA está separado no repositório [`LOTUSUS-API`](https://github.com/sthefanygsa/LOTUSUS-API), contendo `api/perguntar.js` e `package.json`.)*

---

## Como rodar localmente

### 1. Clonar o repositório
```bash
git clone https://github.com/sthefanygsa/LOTUS.git
cd LOTUS
```

### 2. Abrir o front-end
Você pode abrir o projeto usando a extensão **Live Server** no VS Code (recomendado) ou qualquer servidor estático local, por exemplo:
```bash
npx serve .
```

> **Observação sobre a IA em ambiente local:** por segurança, o CORS da API na Vercel permite apenas requisições vindas de `https://lotusus.com.br` e `https://www.lotusus.com.br`. Ao rodar localmente, as páginas e as perguntas rápidas funcionarão normalmente; para testar o envio livre à IA em `localhost`, adicione sua origem local na lista `ALLOWED_ORIGINS` do repositório [`LOTUSUS-API`](https://github.com/sthefanygsa/LOTUSUS-API) ou configure suas próprias variáveis de ambiente (`GEMINI_API_KEY` e `GEMINI_MODEL`).

---

## Versão

- **v1.0.0** — Lançamento inicial com páginas temáticas baseadas no SUS/ECA, botão de saída rápida (ESC), front-end publicado na HostGator e integração com Gemini API via função serverless na Vercel.