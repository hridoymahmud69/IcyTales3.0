<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * The payment gateway could not start a payment (unreachable, misconfigured or refused).
 */
class PaymentGatewayException extends RuntimeException {}
