<?php

namespace App\Controller\User;

use App\Entity\User\User;
use App\Service\Auth\AuthService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/users')]
#[IsGranted(User::ROLE_ADMIN)]
final class UserController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var AuthService
     */
    private AuthService $authService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param AuthService $authService
     */
    public function __construct(EntityManagerInterface $entityManager, AuthService $authService)
    {
        $this->entityManager = $entityManager;
        $this->authService = $authService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_users', methods: [Request::METHOD_GET])]
    public function getUsers(Request $request): JsonResponse
    {
        $users = $this->entityManager->getRepository(User::class)->getItems($request->query->all());

        return $this->json($users, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_user_by_id', methods: [Request::METHOD_GET])]
    public function getUserById(string $id): JsonResponse
    {
        return $this->json($this->authService->checkIfObjectExist($id), Response::HTTP_OK);
    }

    /**
     * Admin can create a user with any role: {"email": "...", "password": "...", "role": "ROLE_MANAGER"}
     *
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_user', methods: [Request::METHOD_POST])]
    public function createUser(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $user = $this->authService->createUser($data, $data['role'] ?? User::ROLE_CLIENT);

        return $this->json($user, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}/role', name: 'app_update_user_role', methods: [Request::METHOD_PATCH])]
    public function updateUserRole(string $id, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $user = $this->authService->changeRole($id, $data['role'] ?? null);

        return $this->json($user, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_user_by_id', methods: [Request::METHOD_DELETE])]
    public function deleteUserById(string $id): JsonResponse
    {
        $user = $this->authService->checkIfObjectExist($id);

        if ($user === $this->getUser()) {
            return $this->json(['message' => 'You can\'t delete yourself'], Response::HTTP_FORBIDDEN);
        }

        $this->authService->deleteUser($user);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
