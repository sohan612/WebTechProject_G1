
<?php

class CartModel
{
    // Get Cart Items
    function getCartItems()
    {
        return $_SESSION["cart"] ?? [];
    }

    // Remove Product
    function removeProduct($productId)
    {
        if (isset($_SESSION["cart"][$productId])) {
            unset($_SESSION["cart"][$productId]);
        }
    }

    // Update Quantity
 function updateQuantity($productId, $quantity)
    {
        if (isset($_SESSION["cart"][$productId])) {

            if ($quantity <= 0) {
                unset($_SESSION["cart"][$productId]);
            } elseif ($quantity <= 100) {
                $_SESSION["cart"][$productId]["quantity"] = $quantity;
            }
        }
    }

    // Clear Cart
    function clearCart()
    {
        $_SESSION["cart"] = [];
    }

    // Calculate Cart Summary
    function getCartSummary()
    {
        $cart = $this->getCartItems();

        $totalItems = 0;
        $totalAmount = 0;

        foreach ($cart as $item) {

            $totalItems += $item["quantity"];

            $totalAmount += $item["price"] * $item["quantity"];
        }

        return [
            "totalItems" => $totalItems,
            "totalAmount" => $totalAmount
        ];
    }
}

?>
