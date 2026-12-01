# InclusIA

### Tecnologia e acessibilidade para uma comunicacao mais inclusiva

O **InclusIA** e um projeto desenvolvido para facilitar a comunicacao de pessoas com deficiencia intelectual, necessidades especificas ou dificuldades de comunicacao verbal.

A plataforma utiliza recursos visuais, sonoros e ferramentas de acessibilidade para tornar a comunicacao mais simples, intuitiva e inclusiva, contribuindo para a autonomia dos usuarios em diferentes situacoes do cotidiano.

O projeto tem como objetivo utilizar a tecnologia como ferramenta de inclusao social, promovendo acessibilidade e novas possibilidades de comunicacao.

## Objetivo

Desenvolver uma aplicacao web acessivel que auxilie pessoas com dificuldades de comunicacao a expressarem suas necessidades, preferencias e mensagens por meio de recursos visuais e sonoros.

## Funcionalidades

- **Comunicacao visual:** utilizacao de imagens para facilitar a expressao de necessidades e mensagens.
- **Recursos de audio:** reproducao de sons e mensagens por meio de botoes interativos.
- **Interatividade:** execucao de funcionalidades por meio de eventos de clique e interacao com elementos da interface.
- **Acessibilidade visual:** botoes grandes, textos em letras maiusculas e elementos que facilitam a navegacao.
- **Integracao com VLibras:** recurso de acessibilidade para traducao de conteudo para Libras.
- **Cadastro de usuarios:** interface para cadastro e gerenciamento de informacoes.
- **Processamento de dados:** utilizacao de PHP para processamento no servidor e integracao com banco de dados.

## Tecnologias utilizadas

| Tecnologia | Finalidade |

| HTML5 | Estruturacao das paginas web |
| CSS3 | Estilizacao e layout da interface |
| JavaScript | Interatividade e manipulacao de eventos |
| PHP | Processamento back-end |
| Banco de dados | Armazenamento e gerenciamento de dados |
| VLibras | Recurso de acessibilidade em Libras |
| Git | Controle de versao |
| GitHub | Hospedagem do repositorio e colaboracao |

## Acessibilidade

A acessibilidade e um dos principais requisitos do InclusIA. A interface foi pensada para reduzir barreiras de comunicacao por meio de elementos visuais intuitivos, botoes de facil identificacao e recursos de audio.

O projeto busca proporcionar uma experiencia de navegacao simples, considerando diferentes necessidades e formas de comunicacao.


## Como executar (XAMPP)

1. Copie a pasta do projeto para dentro de `C:\xampp\htdocs\` (ex.: `C:\xampp\htdocs\PI-2026`).
2. No painel do XAMPP, ligue o **Apache** e o **MySQL**.
3. Abra o site pelo navegador em `http://localhost/PI-2026/index.html`.
   - Nao abra o arquivo com dois cliques nem use o Live Server: o PHP so funciona pelo Apache.
4. Na primeira vez, o banco `inclusIA` e as tabelas sao criados automaticamente a partir do arquivo `banco.sql`
   (se quiser, tambem e possivel importar o `banco.sql` manualmente: `mysql -u root < banco.sql`).

A conexao com o MySQL fica em `conexao.php` (usuario `root`, sem senha, que e o padrao do XAMPP).
