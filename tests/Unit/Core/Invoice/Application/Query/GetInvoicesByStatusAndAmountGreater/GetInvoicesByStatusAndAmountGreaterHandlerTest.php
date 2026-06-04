<?php

namespace App\Tests\Unit\Core\Invoice\Application\Query\GetInvoicesByStatusAndAmountGreater;

use App\Core\Invoice\Application\Query\GetInvoicesByStatusAndAmountGreater\GetInvoicesByStatusAndAmountGreaterHandler;
use App\Core\Invoice\Application\Query\GetInvoicesByStatusAndAmountGreater\GetInvoicesByStatusAndAmountGreaterQuery;
use App\Core\Invoice\Domain\Invoice;
use App\Core\Invoice\Domain\Repository\InvoiceRepositoryInterface;
use App\Core\Invoice\Domain\Status\InvoiceStatus;
use App\Core\User\Domain\User;
use PHPUnit\Framework\TestCase;

class GetInvoicesByStatusAndAmountGreaterHandlerTest extends TestCase
{
    public function test_handle_uses_status_and_amount_from_query(): void
    {
        $amount = 10000;
        $status = InvoiceStatus::PAID;

        $user = $this->createMock(User::class);
        $user->method('getEmail')->willReturn('user@example.com');

        $invoice = $this->createMock(Invoice::class);
        $invoice->method('getId')->willReturn(7);
        $invoice->method('getUser')->willReturn($user);
        $invoice->method('getAmount')->willReturn(12500);

        $repository = $this->createMock(InvoiceRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('getInvoicesWithGreaterAmountAndStatus')
            ->with($amount, $status)
            ->willReturn([$invoice]);

        $handler = new GetInvoicesByStatusAndAmountGreaterHandler($repository);

        $result = $handler(new GetInvoicesByStatusAndAmountGreaterQuery($status, $amount));

        self::assertCount(1, $result);
        self::assertSame(7, $result[0]->id);
        self::assertSame('user@example.com', $result[0]->email);
        self::assertSame(12500, $result[0]->amount);
    }
}
