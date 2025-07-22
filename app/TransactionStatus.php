<?php

namespace App;

enum TransactionStatus: int
{
    case PENDING = 0;
    case WAITING_CONFIRMATION = 1;
    case ACCEPTED = 2;
    case REJECTED = 3;
    case CANCELLED = 4;
    case COMPLETED = 5;
    case SHIPPED = 6;
    case DELIVERED = 7;
    case EXPIRED = 8;
    case DISPUTE = 9;
    case REFUNDED = 10;
    case CANCELLED_BY_SELLER = 11;
    case CANCELLED_BY_BUYER = 12;
    case CANCELLED_BY_ADMIN = 13;
    case CANCELLED_BY_SYSTEM = 14;
    case REPORTED = 15;
}
