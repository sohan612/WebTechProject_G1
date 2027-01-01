
<?php

require_once __DIR__ . "/../models/CartModel.php";

class CartController
{
    private $cartModel;

    function __construct()
    {
        $this->cartModel = new CartModel();
    }

    // Show Cart Items
    function showCart()
    {
        $cart = $this->cartModel->getCartItems();

        $summary = $this->cartModel->getCartSummary();

        return [
            "cart" => $cart,
            "totalItems" => $summary["totalItems"],
            "totalAmount" => $summary["totalAmount"]
        ];
    }

    // Handle Cart Actions
    function handleCartAction()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // Clear Cart
            if (isset($_POST["clearCart"])) {

                $this->cartModel->clearCart();

            }

            // Remove Product
            elseif (isset($_POST["removeProduct"])) {

                $productId = (int)$_POST["removeProduct"];

                $this->cartModel->removeProduct($productId);

            }

            // Update Quantity
            elseif (isset($_POST["updateQuantity"])) {

                $productId = (int)$_POST["productId"];
                $quantity = (int)$_POST["quantity"];

                $this->cartModel->updateQuantity(
                    $productId,
                    $quantity
                );

            }

            header("Location: cart_mvc.php");
            exit();
        }
    }
}

?>
