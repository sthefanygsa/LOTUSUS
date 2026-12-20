# LotuSUS 🪷

Aplicacao web voltada para apoio informacional em saude, com paginas em HTML e integracao de respostas via PHP. O projeto foi organizado para funcionar no computador e no celular, mantendo a configuracao de inteligencia artificial fora do front-end.

## Visao geral

O LotuSUS reune conteudo educativo e ferramentas de consulta em paginas separadas, alem de um endpoint em PHP para responder perguntas por meio de API de IA. A separacao entre arquivos HTML e scripts PHP ajuda na manutencao e permite publicar o site em hospedagem compartilhada tradicional.

## Funcionalidades

- Pagina inicial com acesso as areas do projeto (`index.html`).
- Secoes tematicas dedicadas a direitos (`direitos.html`), gestacao (`gestacao.html`), menstruacao (`menstruacao.html`), prevencao (`prevencao.html`) e informacoes institucionais (`sobre.html`).
- Integracao de perguntas e respostas via `perguntar.php`.
- Configuracao centralizada de IA em `config-ia.php`.
- Identidade visual com `logo.png`.

## Estrutura do projeto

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
├── readme.md
└── sobre.html
```

## Tecnologias utilizadas

- HTML5
- CSS e JavaScript (embutidos ou vinculados nas paginas HTML)
- PHP
- API de inteligencia artificial configurada no servidor
- Hospedagem web com cPanel e diretorio `public_html`

## Como executar localmente

Como o projeto utiliza PHP para processar consultas, abrir o `index.html` diretamente no navegador nao executa o `perguntar.php` nem o `config-ia.php`.

1. Clone ou baixe o repositorio para a pasta `LOTUS`.
2. Configure um ambiente local com suporte a PHP (como XAMPP, Laragon ou servidor PHP integrado).
3. Revise o `config-ia.php` e garanta que a chave de API esteja definida fora do controle de versao (ou via variaveis de ambiente).
4. Acesse `index.html` pelo endereco local configurado no servidor.

## Seguranca e configuracao

- Nao publique chaves de API, tokens ou credenciais reais no repositorio.
- Mantenha arquivos sensiveis ou regras locais ignorados no `.gitignore`.
- Valide no servidor o formato de entrada e o retorno do `perguntar.php` antes de abrir o site ao publico.

## Deploy e publicacao

1. Envie os arquivos da pasta `LOTUSUS` para o diretorio `public_html` da hospedagem.
2. Confirme que `config-ia.php` e `perguntar.php` estao acessiveis pelo PHP do servidor.
3. Vincule o dominio principal na conta da hospedagem e aguarde a propagacao de DNS e o certificado SSL.
4. Teste todas as rotas HTML e o envio de perguntas em aba anonima no computador e no celular.

## Avisos importantes

- As respostas geradas por IA tem carater informativo e nao substituem consulta, diagnostico ou acompanhamento medico.
- Alteracoes de dominio e propagacao de DNS podem levar horas para responder de forma uniforme em redes moveis.

## Autoria e contexto

Projeto desenvolvido para apresentacao em hackathon.

- Repositorio: https://github.com/sthefanygsa/LOTUSUS