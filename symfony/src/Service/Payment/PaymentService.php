<?php

namespace App\Service\Payment;

use App\Entity\Payment\Payment;
use App\Repository\Payment\PaymentRepository;
use App\Service\BaseService;
use App\Service\Policy\PolicyService;
use DateTime;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PaymentService extends BaseService
{

    /**
     * @var PaymentRepository
     */
    private PaymentRepository $paymentRepository;

    /**
     * @var PolicyService
     */
    private PolicyService $policyService;

    /**
     * @param PaymentRepository $paymentRepository
     * @param PolicyService $policyService
     */
    public function __construct(PaymentRepository $paymentRepository, PolicyService $policyService)
    {
        $this->paymentRepository = $paymentRepository;
        $this->policyService = $policyService;
    }

    /**
     * @param array $data
     * @return Payment
     */
    public function createPayment(array $data): Payment
    {
        $this->checkRequiredFields($data, ['policyId', 'amount', 'method']);

        $payment = new Payment();

        $payment
            ->setPolicy($this->policyService->checkIfObjectExist($data['policyId']))
            ->setAmount($this->checkNumber($data['amount'], 'amount', 0.01))
            ->setMethod($this->checkAllowedValue($data['method'], Payment::METHODS, 'method'))
            ->setPaymentDate(
                isset($data['paymentDate']) ? $this->parseDate($data['paymentDate'], 'paymentDate') : new DateTime()
            );

        if (isset($data['status'])) {
            $payment->setStatus($this->checkAllowedValue($data['status'], Payment::STATUSES, 'status'));
        }

        $this->paymentRepository->save($payment);

        return $payment;
    }

    /**
     * @param string $id
     * @param array $data
     * @return Payment
     */
    public function updatePayment(string $id, array $data): Payment
    {
        $payment = $this->checkIfObjectExist($id);

        if (isset($data['policyId'])) {
            $payment->setPolicy($this->policyService->checkIfObjectExist($data['policyId']));
        }

        if (isset($data['amount'])) {
            $payment->setAmount($this->checkNumber($data['amount'], 'amount', 0.01));
        }

        if (isset($data['paymentDate'])) {
            $payment->setPaymentDate($this->parseDate($data['paymentDate'], 'paymentDate'));
        }

        if (isset($data['method'])) {
            $payment->setMethod($this->checkAllowedValue($data['method'], Payment::METHODS, 'method'));
        }

        if (isset($data['status'])) {
            $payment->setStatus($this->checkAllowedValue($data['status'], Payment::STATUSES, 'status'));
        }

        $this->paymentRepository->save($payment);

        return $payment;
    }

    /**
     * @param string $id
     * @return Payment
     */
    public function checkIfObjectExist(string $id): Payment
    {
        /** @var Payment $payment */
        $payment = $this->paymentRepository->findOneBy(['id' => $id]);

        if (empty($payment)) {
            throw new NotFoundHttpException('Payment not found');
        }

        return $payment;
    }

    /**
     * @param Payment $payment
     * @return void
     */
    public function deletePayment(Payment $payment): void
    {
        $this->paymentRepository->delete($payment);
    }

}
