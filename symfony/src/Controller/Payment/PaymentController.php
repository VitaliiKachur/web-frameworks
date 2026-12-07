<?php

namespace App\Controller\Payment;

use App\Entity\Payment\Payment;
use App\Entity\User\User;
use App\Service\Payment\PaymentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/payments')]
final class PaymentController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var PaymentService
     */
    private PaymentService $paymentService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param PaymentService $paymentService
     */
    public function __construct(EntityManagerInterface $entityManager, PaymentService $paymentService)
    {
        $this->entityManager = $entityManager;
        $this->paymentService = $paymentService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_payments', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getPayments(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $payments = $this->entityManager->getRepository(Payment::class)->getItems($queryParams);

        return $this->json($payments, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_payment_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getPaymentById(string $id): JsonResponse
    {
        $payment = $this->paymentService->checkIfObjectExist($id);

        return $this->json($payment, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_payment', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function createPayment(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $payment = $this->paymentService->createPayment($requestData);

        return $this->json($payment, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_payment_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function updatePaymentById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $payment = $this->paymentService->updatePayment($id, $requestData);

        return $this->json($payment, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_payment_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deletePaymentById(string $id): JsonResponse
    {
        $payment = $this->paymentService->checkIfObjectExist($id);

        $this->paymentService->deletePayment($payment);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
