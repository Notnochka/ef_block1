<?php

function orderPizza(string $size = 'medium', string $crust = 'thin', array $toppings = ['cheese']): string {
    $toppingsList = implode(', ', $toppings);
    return "Заказ: $size пицца на $crust тесте с $toppingsList";
}

//echo orderPizza();  
//echo orderPizza(size: "large", toppings: ["cheese", "pepperoni"]);