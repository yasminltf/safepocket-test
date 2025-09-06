<?php

namespace App;

enum ServiceTransactionStatus: int
{
    case PENDING = 0;
    case WAITING_CONFIRMATION = 1;
    case ACCEPTED = 2; // Payment completed, waiting for service start
    case IN_PROGRESS = 3; // Service work in progress
    case COMPLETED = 4; // Service completed by provider, waiting client confirmation
    case SUCCESSFUL = 5; // Client confirmed service delivery
    case REJECTED = 6;
    case CANCELLED = 7;
    case EXPIRED = 8;
    case DISPUTE = 9;
    case REFUNDED = 10;
    case CANCELLED_BY_CLIENT = 11;
    case CANCELLED_BY_PROVIDER = 12;
    case CANCELLED_BY_ADMIN = 13;
    case CANCELLED_BY_SYSTEM = 14;
    case REPORTED = 15;
}
