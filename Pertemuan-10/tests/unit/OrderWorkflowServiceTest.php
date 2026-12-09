<?php

use App\Services\OrderWorkflowService;
use CodeIgniter\Test\CIUnitTestCase;

final class OrderWorkflowServiceTest extends CIUnitTestCase
{
    private OrderWorkflowService $workflow;

    protected function setUp(): void
    {
        parent::setUp();
        $this->workflow = new OrderWorkflowService();
    }

    public function testOnlyAdminCanVerifySubmittedPayment(): void
    {
        $this->assertTrue($this->workflow->canVerifyPayment('submitted', 'waiting_verification', 'admin')['allowed']);
        $this->assertFalse($this->workflow->canVerifyPayment('submitted', 'waiting_verification', 'operator')['allowed']);
        $this->assertFalse($this->workflow->canVerifyPayment('submitted', 'waiting_verification', 'customer')['allowed']);
        $this->assertFalse($this->workflow->canVerifyPayment('unpaid', 'pending_payment', 'admin')['allowed']);
    }

    public function testCustomerCanUploadProofOnlyWhenUnpaidOrRejected(): void
    {
        $this->assertTrue($this->workflow->canUploadPaymentProof('unpaid', 'pending_payment')['allowed']);
        $this->assertTrue($this->workflow->canUploadPaymentProof('rejected', 'pending_payment')['allowed']);
        $this->assertFalse($this->workflow->canUploadPaymentProof('submitted', 'waiting_verification')['allowed']);
        $this->assertFalse($this->workflow->canUploadPaymentProof('verified', 'processing')['allowed']);
        $this->assertFalse($this->workflow->canUploadPaymentProof('unpaid', 'cancelled')['allowed']);
    }

    public function testCannotProcessOrShipBeforePaymentVerified(): void
    {
        $this->assertFalse($this->workflow->canTransitionOrderStatus('waiting_verification', 'processing', 'admin', 'submitted')['allowed']);
        $this->assertFalse($this->workflow->canTransitionOrderStatus('processing', 'shipped', 'operator', 'unpaid')['allowed']);
    }

    public function testOperatorCanOnlyPerformFulfillmentTransitions(): void
    {
        $this->assertTrue($this->workflow->canTransitionOrderStatus('processing', 'shipped', 'operator', 'verified')['allowed']);
        $this->assertTrue($this->workflow->canTransitionOrderStatus('shipped', 'completed', 'operator', 'verified')['allowed']);
        $this->assertFalse($this->workflow->canTransitionOrderStatus('processing', 'cancelled', 'operator', 'verified')['allowed']);
    }

    public function testCannotJumpDirectlyFromPendingToCompleted(): void
    {
        $this->assertFalse($this->workflow->canTransitionOrderStatus('pending_payment', 'completed', 'admin', 'verified')['allowed']);
    }

    public function testUpdateShipmentPermissionsAndPreconditions(): void
    {
        $this->assertTrue($this->workflow->canUpdateShipment('processing', 'verified', 'operator')['allowed']);
        $this->assertTrue($this->workflow->canUpdateShipment('processing', 'verified', 'admin')['allowed']);
        $this->assertFalse($this->workflow->canUpdateShipment('processing', 'verified', 'customer')['allowed']);
        $this->assertFalse($this->workflow->canUpdateShipment('pending_payment', 'unpaid', 'operator')['allowed']);
    }

    public function testPhysicalOrderDeletionIsAlwaysBlocked(): void
    {
        $this->assertFalse($this->workflow->canPhysicallyDeleteOrder('verified'));
        $this->assertFalse($this->workflow->canPhysicallyDeleteOrder('unpaid'));
    }
}
