<?php

class ComunidadeController extends Controller
{
    public function index(): void
    {
        $filtros = array_fill_keys(
            ['buscar', 'categoria', 'plataforma', 'idade', 'idioma', 'min', 'max'],
            '',
        );
        $jogos = (new Game())->catalogo($filtros + ['ordem' => 'vendas']);
        $this->view('comunidade/index', [
            'titulo' => 'Central de Comunidade',
            'historias' => require __DIR__.'/../config/historias.php',
            'ranking' => array_slice(array_filter($jogos, fn($g) => $g['vendas'] > 0), 0, 5),
        ]);
    }

    public function historia(int $id): void
    {
        $historias = require __DIR__.'/../config/historias.php';
        if (!isset($historias[$id])) {
            http_response_code(404);
            require __DIR__.'/../views/erros/404.php';
            return;
        }
        $artigo = $historias[$id];
        $jogos = array_column((new Game())->listarGames(), null, 'codigo');
        $jogo = $jogos[$artigo['codigo']] ?? null;
        $votos = (new Enquete())->resultado($id,(int)(Auth::cliente()['id'] ?? 0));
        $this->view('comunidade/historia', compact('artigo','jogo','historias','id','votos') + ['titulo'=>$artigo['titulo']]);
    }

    public function votar(int $id): void
    {
        Auth::exigirCliente();
        $historias = require __DIR__.'/../config/historias.php';
        $escolha = $_POST['escolha'] ?? null;
        if (isset($historias[$id]) && in_array($escolha,['0','1'],true)) {
            (new Enquete())->votar($id,Auth::cliente()['id'],(int)$escolha);
        }
        header('Location: '.url('historia/'.$id).'#enquete');
        exit;
    }

    public function quiz(): void
    {
        $catalogo = [];
        foreach ((new Game())->listarGames() as $g) {
            if ($g['estoque'] > 0) {
                $catalogo[] = [
                    'id' => (int) $g['id'],
                    'titulo' => $g['titulo'],
                    'imagem' => imagemGame($g['imagem']),
                    'url' => url('jogo/' . $g['id']),
                    'favorito' => url('favorito/' . $g['id']),
                ];
            }
        }
        $this->view('comunidade/quiz', ['titulo' => 'Qual jogo combina com você?', 'catalogo' => $catalogo]);
    }

    public function cyberpunk(): void
    {
        $this->fa('cyberpunk');
    }
    public function lucia(): void
    {
        $this->fa('lucia');
    }

    private function fa(string $chave): void
    {
        $dados = require __DIR__ . '/../config/quizzes.php';
        $quiz = $dados[$chave];
        $votos = [];
        foreach ($quiz['perguntas'] as $i => [$pergunta, $opcoes]) {
            $v = $_GET['r'][$i] ?? '';
            if (is_string($v) && array_key_exists($v, $opcoes)) {
                $votos[] = $v;
            }
        }
        $resultado = null;
        if (count($votos) === count($quiz['perguntas'])) {
            $pontos = array_count_values($votos);
            arsort($pontos);
            $resultado = $quiz['resultados'][array_key_first($pontos)];
        }
        $this->view('comunidade/fa', $quiz + compact('chave', 'resultado'));
    }
}
