<?php

namespace core;

class Controller
{
    protected $template;
    protected $session;
    protected $errorMessages;
    protected $messages;
    public $isPost = false;
    public $isGet  = false;
    public $post;
    public $get;

    public function __construct()
    {
        $action = Core::get()->actionName;
        $module = Core::get()->moduleName;
        $path = "views/{$module}/{$action}.php";
        $this->template = new Template($path);
        $this->session = new Session();
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'POST':
                $this->isPost = true;
                break;
            case 'GET':
                $this->isGet = true;
                break;
        }
        $this->post = new Post();
        $this->get = new Get();
        $this->errorMessages = [];
        $this->messages = [];
    }

    public function render($pathToView = null){
        if(!empty($pathToView))
            $this->template->setTemplateFilePath($pathToView);
        return[
            'Content' => $this->template->getHTML()
        ];
    }

    public function redirect($path)
    {
        header("Location:{$path}");
        die;
    }

    public function addErrorMessage($message = null): void{
        $this->errorMessages[] = $message;
        $this->template->setParam('error_message', implode('<br/>', $this->errorMessages));
    }

    protected function extractCarId($params) {
        if (is_array($params) && !empty($params[0]) && is_numeric($params[0])) {
            return (int)$params[0];
        }

        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            return (int)$_GET['id'];
        }

        if (is_numeric($params)) {
            return (int)$params;
        }

        if (is_array($params) && isset($params['id']) && is_numeric($params['id'])) {
            return (int)$params['id'];
        }

        $url = $_SERVER['REQUEST_URI'];

        if (preg_match('/cars\/view\/(\d+)/', $url, $matches)) {
            return (int)$matches[1];
        }

        if (preg_match('/[?&]id=(\d+)/', $url, $matches)) {
            return (int)$matches[1];
        }

        return 0;
    }

    protected function extractOrderId($params)
    {
        if (is_array($params) && !empty($params[0]) && is_numeric($params[0])) {
            return (int)$params[0];
        }

        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            return (int)$_GET['id'];
        }

        $url = $_SERVER['REQUEST_URI'];
        if (preg_match('/orders\/(view|cancel|delete)\/(\d+)/', $url, $matches)) {
            return (int)$matches[2];
        }

        return 0;
    }


    public function clearErrorMessage(): void{
        $this->errorMessages = [];
        $this->template->setParam('error_message', null);
    }

    public function isErrorMessageExists(): bool{
        return count($this->errorMessages) > 0;
    }

    public function addMessage($message = null): void{
        $this->messages[] = $message;
        $this->template->setParam('success_message', implode('<br/>', $this->messages));
    }

    public function clearMessage(): void{
        $this->messages = [];
        $this->template->setParam('success_message', null);
    }

    public function isMessageExists(): bool{
        return count($this->messages) > 0;
    }
}