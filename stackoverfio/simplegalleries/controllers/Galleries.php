<?php

namespace stackoverfio\Simplegalleries\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class Galleries extends Controller
{
    public $implement = [
        'Backend.Behaviors.ListController',
        'Backend.Behaviors.FormController',
    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';


    public $requiredPermissions = ['stackoverfio.simplegalleries.manage'];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('stackoverfio.Simplegalleries', 'simplegalleries');
    }

    public function index()
    {
        return $this->asExtension('ListController')->index();
    }
    public function create()
    {
        return $this->asExtension('FormController')->create();
    }
    public function update($id = null)
    {
        return $this->asExtension('FormController')->update($id);
    }
    public function preview($id = null)
    {
        return $this->asExtension('FormController')->preview($id);
    }
}
