
<?php

require_once __DIR__ . "/../models/DashboardModel.php";

class DashboardController
{
    private $dashboardModel;

    function __construct()
    {
        $this->dashboardModel = new DashboardModel();
    }

    function showDashboard()
    {
        $totalProducts = $this->dashboardModel->getTotalProducts();

        $totalCategories = $this->dashboardModel->getTotalCategories();

        $recentProducts = $this->dashboardModel->getRecentProducts();

        return [
            "totalProducts" => $totalProducts,
            "totalCategories" => $totalCategories,
            "recentProducts" => $recentProducts
        ];
    }

    function closeConnection()
    {
        $this->dashboardModel->closeConnection();
    }
}

?>
