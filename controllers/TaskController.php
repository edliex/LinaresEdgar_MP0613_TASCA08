<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\Tasca;
use App\Helpers\FlashMessages;
use App\Helpers\Validator;
use PDOException;

/**
 * Controlador TaskController: gestiona totes les operacions CRUD de les tasques.
 */
class TaskController
{
    private Tasca $tascaModel;

    /**
     * Inicialitza el model Tasca amb la connexió Singleton de la base de dades.
     */
    public function __construct()
    {
        $pdo = Database::getInstance()->getConnection();
        $this->tascaModel = new Tasca($pdo);
    }

    /**
     * GET /tasques - Mostra el llistat de totes les tasques.
     */
    public function index(): void
    {
        $tasques = $this->tascaModel->getAll();

        $this->carregarVista('tasques/index', [
            'titol'   => 'Llistat de Tasques',
            'tasques' => $tasques,
        ]);
    }

    /**
     * GET /tasques/create - Mostra el formulari per crear una nova tasca.
     */
    public function create(): void
    {
        $this->carregarVista('tasques/create', [
            'titol' => 'Nova Tasca',
        ]);
    }

    /**
     * POST /tasques - Valida i desa una nova tasca a la base de dades.
     */
    public function store(): void
    {
        $nom   = trim($_POST['nom'] ?? '');
        $error = Validator::validateNom($nom);

        if ($error === null) {
            try {
                $this->tascaModel->create($nom);
                FlashMessages::set('success', 'Tasca creada correctament.');
                $this->redirigir('/tasques');
            } catch (PDOException $e) {
                $error = "No s'ha pogut crear la tasca.";
            }
        }

        // Si hi ha error, tornem al formulari amb el missatge i el valor escrit
        $this->carregarVista('tasques/create', [
            'titol' => 'Nova Tasca',
            'error' => $error,
            'nom'   => $nom,
        ]);
    }

    /**
     * GET /tasques/{id}/edit - Mostra el formulari d'edició d'una tasca existent.
     */
    public function edit(string $id): void
    {
        if (!Validator::isValidId($id)) {
            $this->mostrar404();
            return;
        }

        $tasca = $this->tascaModel->find((int) $id);

        if ($tasca === null) {
            $this->mostrar404();
            return;
        }

        $this->carregarVista('tasques/edit', [
            'titol' => 'Editar Tasca',
            'tasca' => $tasca,
        ]);
    }

    /**
     * POST /tasques/{id} - Valida i actualitza una tasca existent.
     */
    public function update(string $id): void
    {
        if (!Validator::isValidId($id)) {
            $this->mostrar404();
            return;
        }

        $tasca = $this->tascaModel->find((int) $id);

        if ($tasca === null) {
            $this->mostrar404();
            return;
        }

        $nom   = trim($_POST['nom'] ?? '');
        $error = Validator::validateNom($nom);

        if ($error === null) {
            try {
                $this->tascaModel->update((int) $id, $nom);
                FlashMessages::set('success', 'Tasca actualitzada correctament.');
                $this->redirigir('/tasques');
            } catch (PDOException $e) {
                $error = "No s'ha pogut actualitzar la tasca.";
            }
        }

        // Si hi ha error, tornem al formulari conservant el text escrit
        $tasca['nom'] = $nom;
        $this->carregarVista('tasques/edit', [
            'titol' => 'Editar Tasca',
            'error' => $error,
            'tasca' => $tasca,
        ]);
    }

    /**
     * POST /tasques/{id}/delete - Elimina una tasca existent.
     */
    public function delete(string $id): void
    {
        if (!Validator::isValidId($id)) {
            $this->mostrar404();
            return;
        }

        $tasca = $this->tascaModel->find((int) $id);

        if ($tasca === null) {
            $this->mostrar404();
            return;
        }

        try {
            $this->tascaModel->delete((int) $id);
            FlashMessages::set('success', 'Tasca eliminada correctament.');
        } catch (PDOException $e) {
            FlashMessages::set('error', "No s'ha pogut eliminar la tasca.");
        }

        $this->redirigir('/tasques');
    }

    // --- Mètodes auxiliars ---

    /**
     * Carrega una vista i li passa les dades en forma de variables.
     */
    private function carregarVista(string $vista, array $dades = []): void
    {
        extract($dades);
        require __DIR__ . "/../views/{$vista}.php";
    }

    /**
     * Redirigeix a una ruta relativa respectant el BASE_PATH.
     */
    private function redirigir(string $url): never
    {
        header('Location: ' . BASE_PATH . $url);
        exit;
    }

    /**
     * Mostra la pàgina d'error 404.
     */
    private function mostrar404(): void
    {
        http_response_code(404);
        $this->carregarVista('home/404', [
            'titol' => '404 - Pàgina no trobada',
        ]);
    }
}