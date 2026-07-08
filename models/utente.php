<?php

class Utente
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function all()
    {
        return $this->conn->query("SELECT * FROM utenti ORDER BY id DESC")
                          ->fetchAll(PDO::FETCH_ASSOC);
    }

   public function create($data)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO utenti (nome, cognome, eta)
         VALUES (:nome, :cognome, :eta)"
    );

    $stmt->execute([
        ':nome' => $data['nome'],
        ':cognome' => $data['cognome'],
        ':eta' => $data['eta']
    ]);
}

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM utenti WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function find($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM utenti WHERE id = :id");
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE utenti SET nome=:nome, cognome=:cognome, eta=:eta WHERE id=:id"
        );

        $stmt->execute([
            ':nome' => $data['nome'],
            ':cognome' => $data['cognome'],
            ':eta' => $data['eta'],
            ':id' => $data['id']
        ]);
    }
}