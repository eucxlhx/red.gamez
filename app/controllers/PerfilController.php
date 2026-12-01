<?php

class PerfilController extends Controller
{
    public const PLATAFORMAS = ['', 'PC', 'PlayStation', 'Xbox', 'Switch', 'Mobile'];

    public function editar(): void
    {
        Auth::exigirCliente();
        $this->mostrar((int) Auth::cliente()['id']);
    }

    public function mostrar(int $id): void
    {
        $perfil = (new Perfil())->buscar($id);
        if (!$perfil) {
            http_response_code(404);
            require __DIR__ . '/../views/erros/404.php';
            return;
        }
        $dono = (int)(Auth::cliente()['id'] ?? 0) === $id;
        $this->view('comunidade/perfil', compact('perfil','dono') + ['titulo'=>'Perfil de jogador']);
    }

    public function salvar(): void
    {
        Auth::exigirCliente();
        $apelido = $this->campo('apelido');
        $bio = $this->campo('bio');
        $plataforma = $this->campo('plataforma');
        if (!$apelido || mb_strlen($apelido)>48 || mb_strlen($bio)>320 || !in_array($plataforma,self::PLATAFORMAS,true)) {
            $this->flash('warning','Confira o apelido, a bio e a plataforma.');
            $this->redirecionar('perfil');
        }
        $foto = null;
        $upload = $_FILES['foto'] ?? [];
        if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $arquivo = $upload['tmp_name'] ?? '';
            $imagem = is_uploaded_file($arquivo) ? @getimagesize($arquivo) : false;
            if (($upload['error'] ?? 1) !== UPLOAD_ERR_OK || !$imagem || filesize($arquivo)>384*1024 ||
                max($imagem[0],$imagem[1])>4096 || !in_array($imagem['mime'],['image/jpeg','image/png','image/webp'],true)) {
                $this->flash('warning','Escolha JPG, PNG ou WebP de até 384 KB e 4096 pixels por lado.');
                $this->redirecionar('perfil');
            }
            $foto = 'data:'.$imagem['mime'].';base64,'.base64_encode(file_get_contents($arquivo));
        }
        (new Perfil())->salvar(Auth::cliente()['id'],$apelido,$bio,$plataforma,$foto,isset($_POST['remover']));
        $this->flash('success','Perfil atualizado.');
        $this->redirecionar('perfil');
    }
}
