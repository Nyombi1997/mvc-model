<?php

class Home
{
    public function showHome()
    {
        $view = new View('accueil');
        $view->render('Your Request | Nouveau départ');
    }
}
