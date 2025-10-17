<?php
namespace OOPWebshop;

class ProductList {
    private array $products = [];

    public function addProduct(Product $product): void {
        $this->products[] = $product;
    }

    public function displayProducts(): void {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>Name</th>
                <th>Category</th>
                <th>Selling Price</th>
                <th>Description</th>
                <th>Info</th>
              </tr>";

        foreach ($this->products as $product) {
            echo "<tr>";
            echo "<td>" . $product->getName() . "</td>";
            echo "<td>" . $product->getCategory() . "</td>";
            echo "<td>€" . number_format($product->getSellingPrice(), 2) . "</td>";
            echo "<td>" . $product->getDescription() . "</td>";
            echo "<td>" . $product->getInfo() . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
}
