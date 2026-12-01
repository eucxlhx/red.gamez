<?php

class Perfil extends Model
{
    public function buscar(int $id): array|false
    {
        $q = $this->pdo->prepare('SELECT c.id, COALESCE(p.apelido,c.nome) AS apelido,
            p.bio, p.plataforma, p.foto FROM clientes c LEFT JOIN perfis p ON p.cliente_id=c.id
            WHERE c.id=?');
        $q->execute([$id]);
        return $q->fetch();
    }

    public function salvar(int $id, string $apelido, string $bio, string $plataforma, ?string $foto, bool $remover): void
    {
        $q = $this->pdo->prepare('INSERT INTO perfis(cliente_id,apelido,bio,plataforma,foto) VALUES(?,?,?,?,?)
            ON DUPLICATE KEY UPDATE apelido=VALUES(apelido),bio=VALUES(bio),plataforma=VALUES(plataforma),
            foto=IF(?,NULL,COALESCE(VALUES(foto),foto))');
        $q->execute([$id,$apelido,$bio,$plataforma,$remover ? null : $foto,(int)$remover]);
    }
}
