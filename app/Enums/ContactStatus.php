<?php

namespace App\Enums;

enum ContactStatus: string
{
    case New = 'new';
    case Read = 'read';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Replied = 'replied';
    case Archived = 'archived';
}
