<?php

class Enquete extends Model
{
    public function resultado(int $historia, int $cliente): array
    {
        $q=$this->pdo->prepare('SELECT escolha, COUNT(*) AS votos, MAX(cliente_id=?) AS meu
            FROM votos_historia WHERE historia=? GROUP BY escolha');
        $q->execute([$cliente,$historia]);
        return array_column($q->fetchAll(),null,'escolha');
    }

    public function votar(int $historia, int $cliente, int $escolha): void
    {
        $q=$this->pdo->prepare('INSERT INTO votos_historia(historia,cliente_id,escolha) VALUES(?,?,?)
            ON DUPLICATE KEY UPDATE escolha=VALUES(escolha)');
        $q->execute([$historia,$cliente,$escolha]);
    }
}
