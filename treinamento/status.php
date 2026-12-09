<?php 

declare(strict_types=1);

function label(string $status): string{
    if($status === "draft"){
        return "Não enviado";
    }
    if($status === "shipped"){
        return "Em Transporte";
    }
    if($status === "delivered"){
        return "Entregue";
    }
    return 'Status desconhecido';

}