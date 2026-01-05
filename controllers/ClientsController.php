<?php
require_once __DIR__ . '/../models/Clients.php';

class ClientsController {

    private $model;

    public function __construct(){
        $this->model = new Client();
    }

   public function index(){
    $clients = $this->model->getAllClients();
    require_once __DIR__ . '/../views/clients/index.php';
}

   public function store(){
   

    if (isset($_POST['save'])) {
        $this->model->store($_POST);
        header("Location: index.php?page=clients");
        exit;
    }
}


    public function edit(){
        $id = $_GET['id'];
        $client = $this->model->getById($id);
        require_once __DIR__ . '/../views/clients/edit.php';
    }

public function update()
{
    if (!isset($_GET['id'])) {
        die("ID client manquant");
    }

    $id = $_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $data = [
            'nom'       => $_POST['nom'],
            'prenom'    => $_POST['prenom'],
            'email'     => $_POST['email'],
            'telephone' => $_POST['telephone'],
            'adresse'   => $_POST['adresse']
        ];

        $this->model->update($id, $data);

        header("Location: index.php?page=clients&action=edit&id==$id");
        exit;
    }
}



    public function delete(){
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?page=clients");
    }
public function show()
{
    $id = $_GET['id'];

    $client = $this->model->getById($id);
    $locations = $this->model->getLocationsByClient($id);

    require_once __DIR__ . '/../views/clients/show.php';
}
public function create()
{
    require_once __DIR__ . '/../views/clients/create_client.php';
}

}