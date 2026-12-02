# RedGamez

**Projeto de Programação Web · Maria Fernanda Bicalho Veloso**

A RedGamez é uma loja de jogos para PC, consoles e dispositivos móveis. O visitante pode começar por uma capa que chamou a atenção, procurar um título com os filtros ou responder a um quiz para descobrir o que jogar. Na ficha de cada jogo, encontra o preço da edição, os idiomas, um trailer, gameplays e a conversa da comunidade. Quem cria uma conta também pode acompanhar preços, comprar jogos, avaliar suas compras e mostrar suas preferências em um perfil público.

[Repositório do projeto](https://github.com/eucxlhx/red.gamez)

![Página inicial da RedGamez](docs/prints/01-home.png)

## A vitrine arcade

Os títulos têm tratamentos gráficos próprios. Cyberpunk 2077 combina amarelo e rosa com letras angulares. Elden Ring usa dourado e títulos serifados. Silent Hill 2 traz tons esverdeados e letras em itálico. No computador, a capa se inclina e o reflexo acompanha a posição do cursor. A área clicável leva diretamente à ficha do jogo.

Na abertura, o carrossel troca de destaque a cada cinco segundos e permite escolher pelas miniaturas, usar o teclado ou deslizar no celular. O visitante pode desligar a troca automática. O dragão vermelho identifica a loja no cabeçalho e no ícone da aba. No canto da tela, o baú da **Lucky Box** flutua e acompanha a rolagem. Um toque leva à área do sorteio semanal. No celular, o atalho ocupa menos espaço, e os efeitos de movimento respeitam a preferência de animação reduzida.

![Exemplo visual das capas temáticas e do atalho da Lucky Box](docs/prints/17-catalogo-arcade.png)

## Catálogo, filtros e lista de desejos

A instalação inclui **34 jogos, dos quais 10 são de terror**. O catálogo reúne títulos como Minecraft, The Sims 4, GTA V Enhanced, Outer Wilds e os remakes de Resident Evil 4, Silent Hill 2 e Dead Space. Os preços correspondem às edições cadastradas na loja de demonstração.

| Como procurar | O que o cliente encontra |
|---|---|
| Nome | Busca pelo título do jogo |
| Plataforma e gênero | Seleção da plataforma da edição à venda e da categoria cadastrada |
| Classificação indicativa | Filtro pela faixa brasileira registrada na ficha |
| Idioma | Jogos com suporte ao idioma escolhido, incluindo texto ou legendas |
| Faixa de preço | Limites mínimo e máximo aplicados ao preço unitário de vitrine, já com a oferta pública vigente |
| Ordenação | Nome, menor preço, maior preço ou unidades vendidas em pedidos confirmados |

Os filtros podem ser combinados e continuam ativos ao mudar de página. Ao favoritar um jogo, o cliente guarda também o preço daquele dia. Se o preço cair, a lista de desejos mostra o valor anterior ao lado do atual.

![Busca com filtros combinados](docs/prints/04-filtros.png)

## Dentro de um jogo

Cada ficha apresenta capa, descrição, gênero, plataforma, classificação, idiomas, preço e estoque. O cliente pode adicionar o título ao carrinho ou aos desejos. Em **Quem já jogou**, os vídeos levam a gameplays daquele título. Blue Prince, por exemplo, tem conteúdo de Cellbit VODS e Northernlion. Cyberpunk 2077 traz Lives do alanzoka e theRadBrad.

Há dois espaços para participar. Em **Opiniões de quem joga**, o cliente conectado pode publicar ou editar uma opinião por título. Já a **avaliação de comprador**, com nota de 1 a 5 e comentário, exige um pedido pago, enviado ou entregue contendo aquele jogo. Os comentários e avaliações incluídos para demonstração vêm identificados na loja.

## Central de Comunidade e perfis

A central reúne matérias ilustradas sobre Blue Prince, Outer Wilds e Hades, enquetes, calendário e cobertura do The Game Awards. Cada conta pode votar uma vez por matéria e alterar o próprio voto. O ranking mostra os mais vendidos da RedGamez. Pelo nome do autor de uma opinião, o leitor chega ao perfil público com apelido, foto, biografia e plataforma preferida.

![Central de Comunidade](docs/prints/09-comunidade.png)

## Quizzes

O quiz **para descobrir o que jogar** combina objetivo, ritmo, companhia e o que mais atrai o jogador. O recomendador cruza as respostas com 20 perfis editoriais e com o estoque da loja. A escolha de companhia elimina sugestões incompatíveis. Objetivo e atrativo recebem os maiores pesos. O resultado apresenta até três jogos, explica cada indicação e permite abrir a ficha ou salvar o título nos desejos.

Por exemplo, investigação, ritmo calmo, jogo solo e quebra-cabeças favorecem **Blue Prince**. Construção, liberdade criativa e companhia favorecem **Minecraft**. Os quizzes de fã de **Cyberpunk 2077** e **Lucia** têm outra dinâmica: cada um usa quatro perguntas para chegar a um dos três perfis de resultado.

![Resultado do quiz com recomendações explicadas](docs/prints/03-quiz-resultado.png)

## Carrinho, campanhas e Lucky Box

O cliente confere as quantidades, as promoções por jogo, o cupom aplicado e o valor final antes de concluir o pedido. A aplicação simula a compra por Pix, cartão ou boleto. O histórico preserva os preços e descontos daquela compra.

| Regra | Comportamento |
|---|---|
| Oferta do dia | Desconto de 20% em um título. O destaque alterna diariamente entre SOMA, Blue Prince e Outlast, no fuso de Brasília. |
| Black Friday | Cyberpunk 2077 recebe 25% da sexta-feira seguinte à quarta quinta-feira de novembro até a segunda-feira subsequente, inclusive. A campanha aparece durante esse intervalo. |
| Combo GTA | Cada unidade de GTA V dá 50% em uma unidade de GTA IV no mesmo pedido. Remover o GTA V elimina o benefício correspondente. |
| Lucky Box | Cada conta pode girar uma vez por semana, de segunda a domingo, no horário de Brasília. O percentual sorteado é 5%, 10%, 15% ou 20%. O cliente pode aplicar ou retirar o cupom no carrinho. |
| Acúmulo | Primeiro entram as promoções dos itens. Depois o cupom incide sobre o saldo. O cálculo usa centavos inteiros e rateia o cupom entre as linhas. |
| Consumo | O cupom é gravado como utilizado na mesma transação da compra. Pedido que falha preserva o cupom. Cancelar devolve as unidades ao estoque e mantém o cupom consumido. |
| Histórico | Cada linha guarda quantidade, preço original, campanha e descontos. O cabeçalho guarda o bruto, a promoção, o cupom, a taxa e o total. Alterações posteriores do catálogo preservam o valor registrado. |

**Exemplo com os preços iniciais.** GTA V custa R$ 99,99 e GTA IV custa R$ 79,90. Com uma unidade de cada, o bruto é R$ 179,89 e o desconto no GTA IV é R$ 39,95. O total antes do cupom é R$ 139,94. Um cupom de 10% desconta R$ 13,99 e deixa o total em R$ 125,95.

![Carrinho com promoções e cupom](docs/prints/05-carrinho.png)

## Área administrativa e requisitos acadêmicos

| CRUD | Operações disponíveis |
|---|---|
| Usuário | Listar, cadastrar, editar perfil ou senha e excluir integrantes da equipe. Acesso de administrador. |
| Cliente | Listar, buscar, cadastrar, editar e excluir clientes sem pedidos. Cadastro público cria perfil de cliente. |
| Categoria | Listar, cadastrar, editar e excluir gêneros sem jogos vinculados. |
| Game | Listar, cadastrar, editar metadados e preço, enviar uma capa e excluir um jogo sem vendas. Upload de JPG, PNG e WebP com validação de conteúdo e limite de 2 MB. |
| Pedido | Listar e consultar itens, lançar pelo painel, editar status ou pagamento, cancelar e excluir. Cancelamentos e exclusões devolvem estoque uma única vez. |

O painel também inclui dashboard, pedidos por status, estoque baixo, vendas mensais e relatório imprimível por período e status. O gerente cuida da operação da loja. A administração de usuários fica restrita ao administrador. A aplicação bloqueia o login por 15 minutos após cinco tentativas inválidas.

![Dashboard administrativo](docs/prints/07-painel.png)

## Tecnologias e organização

- PHP 8, programação orientada a objetos e MVC. O projeto usa PDO e prepared statements na comunicação com MySQL/MariaDB.
- HTML, CSS e JavaScript nativos. O quiz de recomendação usa módulos JavaScript. A aplicação roda diretamente no Apache, sem compilação de frontend ou instalação de pacotes.
- InnoDB, chaves estrangeiras, restrições de unicidade e transações de estoque. O login usa sessões, `password_hash()` e `password_verify()`. Formulários POST incluem token CSRF.
- `index.php` recebe a requisição, inicia a sessão `REDGAMEZSESSID`, carrega as classes e chama `Router`. As rotas de `app/routes.php` associam endereço e método HTTP a um controlador. O controlador chama os modelos e entrega os dados a uma view.

| Caminho | Responsabilidade |
|---|---|
| `app/config/` | Conexão, limites e perguntas dos quizzes de fã |
| `app/core/` | Roteamento, PDO, classe base de modelo, renderização, sessão, CSRF e upload |
| `app/models/` | Entidades e regras de catálogo, preço, pedidos, cupons, avaliações e desejos |
| `app/controllers/` | Fluxos públicos, autenticação e painel |
| `app/views/` | Layouts e telas de loja, comunidade, login e administração |
| `public/` | CSS, JavaScript, tipo de letra local, identidade visual e capas |
| `database/redgamez.sql` | Instalação e dados de demonstração |
| `docs/` | Diagramas, prints, fontes, testes e roteiro do vídeo |

## Como instalar e executar no Windows

1. Instale o XAMPP com PHP 8. No GitHub, abra **Code > Download ZIP** e extraia o arquivo.
2. Crie a pasta `C:\xampp\htdocs\redgamez` e coloque o conteúdo do projeto dentro dela. O caminho final do arquivo principal deve ser `C:\xampp\htdocs\redgamez\index.php`.
3. No painel do XAMPP, inicie **Apache** e **MySQL**.
4. Abra o [phpMyAdmin](http://localhost/phpmyadmin/). Na página inicial, escolha **Importar**, selecione [database/redgamez.sql](database/redgamez.sql) e execute. O script prepara o banco `redgamez` e os dados de demonstração. A conta local precisa de permissão para criar o banco, as tabelas e a rotina de instalação.
5. Abra a [loja](http://localhost/redgamez/) ou o [painel administrativo](http://localhost/redgamez/index.php?url=admin/login). A configuração padrão usa `root` com senha vazia. Para usar outra conta do banco, ajuste [app/config/config.php](app/config/config.php).

O repositório se chama `red.gamez`. A instalação acima usa `redgamez`, sem ponto, como pasta no XAMPP. As capas, o banner, as fontes e os quizzes acompanham o projeto. Trailers, gameplays e páginas editoriais externas precisam de conexão com a internet.

## Acessos de demonstração

| Área | Perfil e nome | E-mail | Senha |
|---|---|---|---|
| Loja | Cliente Evandro | `evandro@gmail.com` | `123456` |
| Painel | Administrador Evandro | `evandro@gmail.com` | `admin123` |
| Painel | Administrador | `admin@gamestock.com` | `admin123` |
| Painel | Gerente Camila Rocha | `gerente@gamestock.com` | `gerente123` |

Evandro usa o mesmo e-mail nas duas áreas. O login da loja e o do painel consultam tabelas separadas, com senhas e permissões próprias.

## Diagramas

**Diagrama de classes do domínio.** As setas de triângulo aberto indicam herança de `Model`. Os modelos compartilham a conexão de `Database`. `Pedido` coordena preço, cupom e estoque em uma transação. `Interacao` concentra as ações de desejos, comentários e avaliações.

![Classes do domínio](docs/diagramas/classes.png)

**Modelo do banco.** Um cliente possui pedidos, giros, desejos, comentários e avaliações. A tabela de comentários vincula a publicação ao jogo e aceita um apelido fictício nos exemplos de demonstração. Cada pedido pode conter vários jogos por meio de `itens_pedido`. As tabelas de desejos e avaliações têm chave composta por cliente e jogo. A unicidade de cliente e semana em `giros` também vale quando a mesma conta usa duas sessões.

![Modelo relacional](docs/diagramas/banco.png)

[Diagrama de classes editável](docs/diagramas/classes.dot) · [Modelo do banco editável](docs/diagramas/banco.dot) · [Definição integral das tabelas](database/redgamez.sql)

## Telas da versão entregue

| Descoberta | Compra | Administração |
|---|---|---|
| [Home no celular](docs/prints/02-mobile.png) | [Carrinho com combo e cupom](docs/prints/05-carrinho.png) | [Dashboard](docs/prints/07-painel.png) |
| [Resultado explicado do quiz](docs/prints/03-quiz-resultado.png) | [Histórico do cliente](docs/prints/06-meus-pedidos.png) | [Pedido e seus descontos](docs/prints/08-pedido-painel.png) |
| [Filtros combinados](docs/prints/04-filtros.png) | [Página de Blue Prince](docs/prints/10-jogo.png) | [Relatório de vendas](docs/prints/11-relatorio.png) |
| [Central de Comunidade](docs/prints/09-comunidade.png) | [Campanhas e Lucky Box](docs/prints/13-ofertas.png) | [Acesso à conta](docs/prints/14-login.png) |
| [Opiniões sobre Blue Prince](docs/prints/12-opinioes.png) | [História ilustrada](docs/prints/15-historia.png) | [Perfil de jogador](docs/prints/16-perfil.png) |

[Créditos e fontes das mídias](docs/midias.md) · [Testes registrados](docs/testes.md) · [Roteiro de apresentação](docs/video-2-minutos.md)
