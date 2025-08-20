<?php

namespace App\Filament\User\Resources\Clientes\Pages;

use App\Filament\User\Resources\Clientes\ClienteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCliente extends CreateRecord
{
    protected static string $resource = ClienteResource::class;
}
