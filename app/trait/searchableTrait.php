<?php
namespace App\Traits;

trait SearchableTrait {
    public function search(array $columns, string $table, string $keyword): array
    {
        $where = [];
        foreach($columns as $col){
            $where[] = "$col LIKE :kw";
        }
        $sql = "SELECT * FROM $table WHERE " . implode(" OR ", $where);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':kw' => "%$keyword%"]);
        return $stmt->fetchAll();
    }
}
