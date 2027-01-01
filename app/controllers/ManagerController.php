
<?php

require_once __DIR__ . "/../models/ManagerModel.php";

class ManagerController
{
    private $managerModel;

    function __construct()
    {
        $this->managerModel = new ManagerModel();
    }

    function showManagerDashboard()
    {
        $products = $this->managerModel->getAllProducts();

        $customers = $this->managerModel->getAllCustomers();

        $categories = $this->managerModel->getAllCategories();

        return [
            "products" => $products,
            "customers" => $customers,
            "categories" => $categories
        ];
    }

    function closeConnection()
    {
        $this->managerModel->closeConnection();
    }
}

?>
