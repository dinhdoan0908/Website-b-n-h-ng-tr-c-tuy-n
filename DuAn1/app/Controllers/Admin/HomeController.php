<?php
class HomeController extends ControllerAdmin
{
    public function dashboard()
    {
        $productModel = new ProductModel();
        $listProduct = $productModel->getAllProduct();
        include 'app/Views/Admin/index.php';
    }
}
