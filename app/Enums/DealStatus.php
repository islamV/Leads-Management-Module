<?php

namespace App\Enums;

enum DealStatus: string
{
    case Pending = 'pending';
    case Won = 'won';
    case Lost = 'lost';
}
