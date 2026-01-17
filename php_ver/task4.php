<?php

enum OrderStatus: string {
    case Pending = 'pending';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
}

function getDeliveryMessage(OrderStatus $status): string {
    return match($status) {
        OrderStatus::Pending => 'Заказ в ожидании',
        OrderStatus::Shipped => 'Заказ отправлен',
        OrderStatus::Delivered => 'Заказ доставлен'
    };
}

//echo getDeliveryMessage(OrderStatus::Pending);
//echo getDeliveryMessage(OrderStatus::Shipped);
//echo getDeliveryMessage(OrderStatus::Delivered);
