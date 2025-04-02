<?php

namespace App;

enum TransactionStatus: int
{
    case PENDING = 0;
    case ACCEPTED = 1;
    case REJECTED = 2;
    case CANCELLED = 3;
    case COMPLETED = 4;
    case SHIPPED = 5;
    case DELIVERED = 6;
    case EXPIRED = 7;
    case DISPUTE = 8;
    case REFUNDED = 9;
    case CANCELLED_BY_SELLER = 10;
    case CANCELLED_BY_BUYER = 11;
    case CANCELLED_BY_ADMIN = 12;
    case CANCELLED_BY_SYSTEM = 13;
}
