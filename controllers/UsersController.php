<?php

namespace controllers;

use core\Controller;
use models\Users;
use core\Core;

class UsersController extends \core\Controller
{

    public function actionLogin(){
        if (Users::IsUserLogged())
            return $this->redirect('/');
        if ($this->isPost){
            $user = Users::FindByLoginAndPassword($this->post->login, $this->post->password);
            if(!empty($user)){
                Users::LoginUser($user);
                return $this->redirect('/');
            }else
                $this->addErrorMessage('Неправильний логін або пароль');

        }
        return $this->render();
    }

    public function actionRegister()
    {
        if ($this->isPost){
            $user =  Users::FindByLogin($this->post->login);
            if (!empty($user)){
                $this->addErrorMessage('Користувач з таким логіном вже існує ');
            }
            if (strlen($this->post->login) === 0)
                $this->addErrorMessage('Логін не вказано');
            if (strlen($this->post->firstname) === 0)
                $this->addErrorMessage('Ім`я не вказано');
            if (strlen($this->post->lastname) === 0)
                $this->addErrorMessage('Прізвище не вказано');
            if (strlen($this->post->password) === 0) {
                $this->addErrorMessage('Пароль не вказано');
            } else {
                if (!preg_match('/^[A-Za-z0-9!@#$%^&*()_+\-=\[\]{};\'\\:"|,.<>\/?]+$/', $this->post->password)) {
                    $this->addErrorMessage('Пароль повинен містити лише англійські літери, цифри та спеціальні символи');
                }
                if (!preg_match('/[A-Z]/', $this->post->password)) {
                    $this->addErrorMessage('Пароль повинен містити хоча б одну велику літеру');
                }
                if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\'\\:"|,.<>\/?]/', $this->post->password)) {
                    $this->addErrorMessage('Пароль повинен містити хоча б один спеціальний символ');
                }
                if (strlen($this->post->password) < 8) {
                    $this->addErrorMessage('Пароль повинен бути не менше 8 символів');
                }
            }
            if (strlen($this->post->password2) === 0)
                $this->addErrorMessage('Повторіть пароль');
            if ($this->post->password != $this->post->password2)
                $this->addErrorMessage('Паролі не співпадають');

            if(!$this->isErrorMessageExists()){
                Users::RegisterUser($this->post->login, $this->post->password, $this->post->firstname, $this->post->lastname);
                return $this->redirect('/');
            }
        }
        return $this->render();
    }

    public function actionLogout(){
        Users::LogoutUser();
        return $this->redirect('/users/login');
    }

    public function actionProfile()
    {
        if (!Users::IsUserLogged()) {
            return $this->redirect('/users/login');
        }

        $user = Users::GetCurrentUser();

        if ($user === null) {
            Users::LogoutUser();
            return $this->redirect('/users/login');
        }

        if ($this->isPost) {
            if (strlen(trim($this->post->firstname ?? '')) === 0)
                $this->addErrorMessage('Ім\'я не вказано');
            if (strlen(trim($this->post->lastname ?? '')) === 0)
                $this->addErrorMessage('Прізвище не вказано');

            if (!empty($this->post->phone)) {
                if (!preg_match('/^[\+]?[0-9\-\(\)\s]+$/', $this->post->phone)) {
                    $this->addErrorMessage('Неправильний формат номера телефону');
                }
            }

            if (!$this->isErrorMessageExists()) {
                $newFirstname = trim($this->post->firstname);
                $newLastname = trim($this->post->lastname);
                $newPhone = trim($this->post->phone ?? '');
                $newAddress = trim($this->post->address ?? '');

                if (
                    $user->firstname === $newFirstname &&
                    $user->lastname === $newLastname &&
                    $user->phone === $newPhone &&
                    $user->address === $newAddress
                ) {
                    $this->addMessage('Ви не внесли жодних змін.');
                } else {
                    $result = Users::UpdateUserProfile((object)[
                        'firstname' => $newFirstname,
                        'lastname' => $newLastname,
                        'phone' => $newPhone,
                        'address' => $newAddress
                    ]);

                    if ($result !== false) {
                        $this->addMessage('Профіль успішно оновлено');
                        $user = Users::GetCurrentUser();
                    } else {
                        $this->addErrorMessage('Помилка збереження даних. Перевірте підключення до бази даних.');
                    }
                }
            }
        }

        $this->template->setParam('user', $user);
        return $this->render();
    }
}