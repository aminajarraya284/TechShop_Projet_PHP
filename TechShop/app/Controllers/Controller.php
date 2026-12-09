<?php
// Classe mère abstraite : les contrôleurs héritent de render().
abstract class Controller {
    protected function render(string $vue, array $data = []): void {
        // extract transforme ['titre'=>'...'] en variable $titre dans la vue.
        extract($data, EXTR_SKIP);
        $message = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/' . $vue . '.php';
        require __DIR__ . '/../Views/footer.php';
    }
}
