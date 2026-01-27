<?php

namespace app\Enums;

enum UserRole: int
{
    case TEACHER = 0;
    case COORDINATOR = 1;
    case ADMIN = 99;
}
