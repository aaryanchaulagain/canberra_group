<?php

namespace App\Enums;

enum LeadStatus: string
{
    case New = 'new';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Contacted = 'contacted';
    case Converted = 'converted';
    case Lost = 'lost';
}
