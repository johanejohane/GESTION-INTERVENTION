<?php 
namespace app\controllers;
use app\utils\Page;
use app\utils\Session;
use flight\Engine;

abstract class BaseController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }
        /** Valeur texte d'un champ POST (trim par défaut ; false pour les mots de passe). */
    protected function post(string $key, bool $trim = true): string
    {
        $value = $_POST[$key] ?? '';

        if (!is_string($value)) {
            return '';
        }

        return $trim ? trim($value) : $value;
    }
    /** Affiche une vue dans le layout commun. */
    protected function render(string $view, array $data = [], string $title = '', int $status = 200): void
    {
        $this->app->response()->status($status);
        echo Page::render($this->app, $view, $data, $title);
    }

    /** Redirige (303). Le code appelant doit faire "return" juste après. */
    protected function redirect(string $path): void
    {
        $this->app->redirect($path);
    }

        protected function flash(string $type, string $message): void
    {
        Session::flash($type, $message);
    }

    /** Page 404 (ressource inexistante). */
    protected function notFound(): void
    {
        $this->app->notFound();
    }

    /** Page 403 (accès refusé). */
    protected function forbidden(): void
    {
        $this->app->forbidden();
    }


    /** Page provisoire pour une fonctionnalité réalisée dans une étape suivante. */
    protected function placeholder(string $heading, int $step): void
    {
        $this->render('placeholder', ['heading' => $heading, 'step' => $step], $heading);
    }

    /** Réponse provisoire pour une action POST pas encore réalisée. */
    protected function comingSoon(int $step, string $redirectTo = '/'): void
    {
        $this->flash('info', "Cette fonctionnalité sera ajoutée à l'étape {$step}.");
        $this->redirect($redirectTo);
    }
}