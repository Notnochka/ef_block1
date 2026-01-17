<?php

function getStatusMessage($status) {
    return match($status) {
        'success' => 'Операция выполнена успешно',
        'error' => 'Произошла ошибка',
        'pending' => 'Операция в ожидании',
        default => 'Неизвестный статус'
    };
}

//echo getStatusMessage('success');
//echo getStatusMessage('error');
//echo getStatusMessage('pending');
//echo getStatusMessage('unknown');
