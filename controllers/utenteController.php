<?php

require_once __DIR__ . '/../models/Utente.php';
require_once __DIR__ . '/../core/session.php';

class UtenteController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new \Utente($conn);
    }

    public function index()
    {
        $utenti = $this->model->all();

        $view = __DIR__ . '/../views/index.view.php';
        require __DIR__ . '/../views/layout.php';
    }

    public function store()
    {
        $data = $_POST;

        if (empty($data['nome']) || empty($data['cognome'])) {
            \Session::flash('error', 'Nome e cognome obbligatori');
            header('Location: ' . BASE_URL . '/');
            exit;
        }

        $this->model->create($data);

        \Session::flash('success', 'Utente creato con successo');

        header('Location: ' . BASE_URL . '/');
        exit;
    }

    public function delete()
    {
        $this->model->delete($_GET['id']);

        \Session::flash('success', 'Utente eliminato');

        header('Location: ' . BASE_URL . '/');
        exit;
    }

    public function edit()
    {
        $utente = $this->model->find($_GET['id']);

        $view = __DIR__ . '/../views/edit.view.php';
        require __DIR__ . '/../views/layout.php';
    }

    public function update()
    {
        $this->model->update($_POST);

        \Session::flash('success', 'Utente aggiornato');

        header('Location: ' . BASE_URL . '/');
        exit;
    }
}