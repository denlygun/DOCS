<?php

namespace controllers;

use core\Controller;
use core\Template;
use models\Cars;

class SiteController extends Controller
{
    public function actionIndex()
    {

        $featuredCars = array_filter([
            Cars::getById(1),
            Cars::getById(3),
            Cars::getById(4)
        ]);

        $this->template->setParam('featuredCars', $featuredCars);

        return $this->render('views/site/index.php');
    }
    public function actionAbout()
    {
        return $this->render('views/site/about.php');
    }
    public function actionContacts()
    {
        return $this->render('views/site/contacts.php');
    }
    public function actionError($code){
        echo $code;
    }
}