# Recomendação de Filmes e Séries

Aplicação web onde usuários publicam um filme ou série que estão pensando em assistir e recebem
recomendações das outras pessoas da plataforma. Cada publicação pode receber votos de *Recomendo*
ou *Não recomendo*, e também pode ser apenas acompanhada por quem quer ver o resultado sem opinar.

Desenvolvida com Laravel e TALL Stack (Tailwind, Alpine.js, Laravel, Livewire).

## Requisitos para executar

O projeto usa **Laravel Sail**, então a única dependência real é o Docker.

- Docker e Docker Compose
- No Windows: WSL2 com o projeto dentro do filesystem Linux

Não é necessário ter PHP, Composer, Node ou MySQL instalados na máquina — tudo roda nos containers.

## Instalação

Clone o repositório e entre na pasta:

```bash
git clone https://github.com/ThalesPudim/ergon-test.git
cd ergon-test
```

Instale as dependências PHP usando um container temporário, sem precisar de PHP local:

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

## Configuração do .env

```bash
cp .env.example .env
```

As variáveis de banco já vêm preparadas para o Sail e não precisam de ajuste:

```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=ergon_test
DB_USERNAME=sail
DB_PASSWORD=password
```

O `DB_HOST` é `mysql` e não `localhost` porque, dentro da rede do Docker, o container do banco
responde pelo nome do serviço.

Suba os containers e gere a chave da aplicação:

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
```

Um atalho útil para não digitar o caminho completo a cada comando:

```bash
alias sail='./vendor/bin/sail'
```

Instale as dependências de frontend e compile os assets:

```bash
sail npm install
sail npm run build
```

Este passo é obrigatório antes de executar a aplicação ou os testes. As views usam a diretiva
`@vite`, que depende do manifest gerado na compilação — sem ele, qualquer página que renderize o
layout retorna erro.

## Migrations

```bash
sail artisan migrate
```

Se precisar recomeçar do zero durante o desenvolvimento:

```bash
sail artisan migrate:fresh
```

## Seeders

O seeder cria uma base de dados suficiente para navegar pela aplicação: 9 usuários e 20
publicações, sendo 3 já encerradas e 2 pertencentes ao usuário fixo de testes.

```bash
sail artisan migrate:fresh --seed
```

Usuário criado para testar as regras de autor:

- **E-mail:** `thales@teste.com`
- **Senha:** `password`

Todos os usuários gerados pela factory usam a mesma senha.

O seeder **não** cria interações de propósito. A factory sortearia pares de usuário e publicação
aleatoriamente e colidiria constantemente com o índice único da tabela `interactions`. Criar as
interações pela própria interface é mais simples e exercita o fluxo real da aplicação.

## Como executar a aplicação

```bash
sail up -d
```

A aplicação fica disponível em `http://localhost`.

Durante o desenvolvimento, `sail npm run dev` mantém o Vite observando os arquivos e recompilando a
cada alteração. Esse comando ocupa o terminal, então use uma segunda aba para os demais comandos.
Para apenas executar o projeto, o `sail npm run build` feito na instalação já é suficiente.

## Como executar os testes

```bash
sail artisan test
```

Apenas os testes de regra de negócio:

```bash
sail artisan test --filter=PostRulesTest
```

Os testes rodam contra um banco MySQL separado (`testing`), configurado no `phpunit.xml`. A escolha
de testar contra MySQL, e não SQLite em memória, é deliberada: as regras mais importantes da
aplicação dependem de constraints do banco, e testar num engine diferente do de produção poderia
aprovar um comportamento que quebraria em execução real.

Os testes que renderizam páginas exigem os assets compilados. Se ainda não executou
`sail npm run build`, faça isso antes.

## Decisões técnicas

### Uma única tabela para votos e acompanhamentos

O requisito determina que votar implica automaticamente acompanhar a publicação. Modelar votos e
acompanhamentos em tabelas separadas exigiria manter dois registros sincronizados a cada voto e
abriria espaço para um estado que a regra proíbe: um voto sem acompanhamento correspondente.

Com uma única tabela `interactions`, contendo `user_id`, `post_id` e `type`, a existência da linha
já significa acompanhamento. Não há o que sincronizar, porque não há duas coisas. A tela de
publicações acompanhadas se resolve com um único filtro por usuário, sem distinguir o tipo de
interação.

### Unicidade garantida pelo banco

A tabela `interactions` possui índice único em `(user_id, post_id)`.

Verificar em PHP se já existe interação antes de gravar deixa uma janela entre a consulta e a
escrita. Dois cliques em sequência rápida podem passar ambos pela verificação — nenhum encontra
registro, ambos decidem criar — e o resultado é voto duplicado, mesmo com a checagem tendo
funcionado nas duas vezes.

O índice único elimina essa janela porque a garantia passa a estar em quem grava o dado. O registro
da interação usa `updateOrCreate`, que é uma operação só, e o índice impede qualquer duplicata que
escape à lógica da aplicação.

### Comportamento na troca de voto

O voto funciona como um vínculo com a publicação. Ao votar, o usuário passa a acompanhar; se
preferir, pode apenas acompanhar sem votar.

Clicar novamente no voto já ativo desfaz a interação por completo, e não apenas o voto. A leitura é
que, ao retirar o voto, o usuário está dizendo que não quer mais vínculo com aquela publicação —
não faria sentido manter um acompanhamento que veio junto com o voto que ele acabou de desfazer.

A mesma regra vale para os três tipos: repetir a interação ativa a desfaz. A interface reflete esses
estados de forma distinta — quem apenas acompanha vê um botão que pode ser clicado para sair, e quem
votou vê um indicador não clicável, já que o requisito não permite votar sem acompanhar.

### Enums em PHP em vez de ENUM do MySQL

`PostType`, `PostStatus` e `InteractionType` são enums do PHP persistidos como string, com cast nos
models. A coluna no banco é `varchar`.

A alternativa seria usar o tipo `ENUM` nativo do MySQL, que garantiria os valores na camada do
banco. Optei pelos enums do PHP porque adicionar um novo valor não exige `ALTER TABLE`, e porque a
validação já usa o enum como fonte de verdade via `Rule::enum()` — valores fora dos casos definidos
são rejeitados antes de chegar ao banco.

Os enums também carregam os rótulos exibidos na interface, mantendo a tradução dos valores num só
lugar.

### Autorização em Policy, não na interface

As três regras de autorização vivem em `PostPolicy`: apenas o autor encerra sua publicação, apenas o
autor exclui, e a exclusão só é permitida enquanto nenhum outro usuário tiver interagido.

A mesma Policy é consultada em dois momentos. O Blade usa `@can` para decidir o que exibir, e os
componentes Livewire chamam `authorize()` antes de executar a ação. Esconder um botão não autoriza
nada — a verificação que importa é a do servidor, e ela acontece no momento da ação, não no momento
em que a tela foi renderizada.

Isso significa, por exemplo, que se um usuário abrir a confirmação de exclusão e outra pessoa votar
na publicação nesse intervalo, a exclusão será recusada mesmo com o botão já visível na tela.

### Regras de negócio nos models

O registro de interação está em `Post::registerInteraction()`, e não em uma camada separada de
Actions ou Services. A regra é pequena e diz respeito diretamente à publicação, então mantê-la no
model evita uma abstração que precisaria ser justificada sem trazer ganho real neste escopo.

O mesmo vale para `Post::hasInteractionsFromOthers()`, consultado pela Policy na regra de exclusão.

### Consultas do feed

O feed carrega os autores com `with('user')` para evitar N+1 e conta recomendações e
não-recomendações com `withCount`, usando subqueries dentro da mesma consulta em vez de carregar
todas as interações e contar em PHP.

A interação do usuário logado é carregada separadamente, filtrada por `user_id`, apenas para saber
qual botão destacar.

### Alpine.js na confirmação de exclusão

O Alpine controla o estado de confirmação antes de excluir uma publicação. Esse estado é
exclusivamente visual: nasce e morre no navegador, não persiste, e nenhuma regra de negócio depende
dele. Enviá-lo ao Livewire custaria uma requisição HTTP apenas para exibir e ocultar um aviso.

A exclusão em si permanece no Livewire, porque toca o banco e precisa passar pela Policy.

### Testes escolhidos

Os três testes protegem regras que dependem de verificação no servidor e não podem ser garantidas
apenas pela interface:

1. **Publicação encerrada não recebe voto** — chamada direta ao componente, sem passar pelos botões.
2. **Usuário não exclui publicação de outro** — a autorização é do autor, mesmo conhecendo o id.
3. **Autor não exclui publicação com interação de terceiros** — votos já registrados não podem ser
   descartados.

Cada teste verifica também o estado do banco depois da tentativa. Não basta a requisição ser
recusada: o dado precisa continuar intacto.

## O que melhoraria com mais tempo

**Interface.** O visual usa o layout padrão do Breeze com ajustes pontuais de Tailwind. Funciona e é
consistente entre as telas, mas foi a parte que recebeu menos atenção. Com mais tempo, trabalharia
uma identidade própria em vez de reaproveitar o starter kit.

**Filtros e busca no feed.** Hoje o feed lista todas as publicações abertas paginadas por data. Um
filtro por tipo (filme ou série) e uma busca por título seriam os próximos passos naturais.

**Testes de componentes Livewire.** Os testes atuais cobrem regras de negócio. Faltam testes dos
componentes em si — renderização, estados dos botões, comportamento da paginação.

**Aviso de encerramento.** Quem acompanha uma publicação não é notificado quando ela é encerrada;
precisa entrar na página de acompanhadas para descobrir. Uma notificação resolveria isso.

**Um caso de canto conhecido.** Se o usuário escolhe acompanhar, depois vota e depois desfaz o voto,
o acompanhamento original também é removido. Distinguir "acompanhou por vontade própria" de
"acompanha porque votou" exigiria uma coluna adicional, o que não pareceu justificável frente ao
ganho.

## Observações sobre o desenvolvimento

Esta foi minha primeira experiência com Livewire e Alpine.js. O Livewire em particular foi o maior
desafio do teste — entender o ciclo de vida dos componentes, como o estado viaja entre servidor e
navegador, e quando faz sentido delegar uma interação ao frontend levou boa parte do tempo de
desenvolvimento.

Optei por escrever os componentes da aplicação no formato de classe, e não com Volt. O Volt veio
junto com o starter kit do Breeze e permanece nas telas de autenticação, mas os componentes que
escrevi seguem o formato tradicional, que achei mais fácil de navegar e entender.

Preferi manter a solução simples e compreensível a implementar recursos adicionais que não
conseguiria explicar. Events, Listeners, notificações e camadas de Service ficaram de fora por essa
razão, não por desconhecimento da existência deles.
