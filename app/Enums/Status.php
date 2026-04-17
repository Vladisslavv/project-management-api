<?php

namespace App\Enums;

enum Status: string
{
    case inProgress = 'in-progress';
    case backlog = 'backlog';
    case done = 'done';
    case rejected = 'rejected';
    case blocked = 'blocked';

}
