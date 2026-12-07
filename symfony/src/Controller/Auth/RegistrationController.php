<?php

namespace App\Controller\Auth;

use App\Entity\User\User;
use App\Service\Auth\AuthService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api')]
final class RegistrationController extends AbstractController
{

    /**
     * @var AuthService
     */
    private AuthService $authService;

    /**
     * @param AuthService $authService
     */
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Login is handled by the firewall: POST /api/login_check {"email": "...", "password": "..."}
     *
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/registration', name: 'app_registration', methods: [Request::METHOD_POST])]
    public function registration(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $user = $this->authService->registration($data);

        return $this->json($user, Response::HTTP_CREATED);
    }

    /**
     * @return JsonResponse
     */
    #[Route('/me', name: 'app_me', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function me(): JsonResponse
    {
        return $this->json($this->getUser(), Response::HTTP_OK);
    }

}
