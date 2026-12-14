<?php

namespace App\Controllers;

/**
 * Controlador HomeController: gestiona la pàgina principal de l'aplicació.
 */
class HomeController
{
    /**
     * GET / - Mostra la pàgina d'inici.
     */
    public function index(): void
    {
        $this->carregarVista('home/index', [
            'titol' => 'Inici - Gestió de Tasques',
        ]);
    }

    /**
     * Carrega una vista i li passa les dades en forma de variables.
     */
    private function carregarVista(string $vista, array $dades = []): void
    {
        extract($dades);
        require __DIR__ . "/../views/{$vista}.php";
    }
}