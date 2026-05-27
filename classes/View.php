<?php

class View
{
    private $template;

    public function __construct($template)
    {
        $this->template = $template;
    }

    public function render($title_page = 'Your Request')
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $bdd = null;
        $databaseFile = MODEL . 'bdd.php';
        if (file_exists($databaseFile)) {
            include $databaseFile;
        }

        $templatePath = VIEW . $this->template;
        if (substr($templatePath, -4) !== '.php') {
            $templatePath .= '.php';
        }

        if (!file_exists($templatePath)) {
            http_response_code(404);
            $templatePath = VIEW . '404.php';
            $title_page = 'Page introuvable | Your Request';
        }

        ob_start();
        include $templatePath;
        $contentPage = ob_get_clean();

        include VIEW . '_gabarit.php';
    }
}
