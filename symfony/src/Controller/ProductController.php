<?php

namespace App\Controller;

use App\Entity\User\User;
use Random\RandomException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ProductController extends AbstractController
{

    /**
     * @var array
     */
    private const PRODUCTS = [
        [
            'id'          => '1',
            'name'        => 'Laptop',
            'description' => 'Laptop 15.6 inch, 16GB RAM',
            'price'       => 25000
        ],
        [
            'id'          => '2',
            'name'        => 'Smartphone',
            'description' => 'Smartphone 6.1 inch, 128GB',
            'price'       => 15000
        ],
        [
            'id'          => '3',
            'name'        => 'Headphones',
            'description' => 'Wireless headphones',
            'price'       => 3000
        ],
    ];

    /**
     * @return JsonResponse
     */
    #[Route('/api/products', name: 'get_products', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getProducts(): JsonResponse
    {
        return new JsonResponse(['data' => self::PRODUCTS], Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/api/products/{id}', name: 'get_product_item', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getProductItem(string $id): JsonResponse
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return new JsonResponse(['data' => ['error' => 'Not found product by id ' . $id]], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse(['data' => $product], Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws RandomException
     */
    #[Route('/api/products', name: 'post_products', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function createProduct(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true);

        $productId = random_int(1, 100);

        $newProductData = [
            'id'          => $productId,
            'name'        => $requestData['name'],
            'description' => $requestData['description'],
            'price'       => $requestData['price']
        ];

        // TODO insert to db

        return new JsonResponse(['data' => $newProductData], Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/api/products/{id}', name: 'patch_product', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function updateProduct(string $id, Request $request): JsonResponse
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return new JsonResponse(['data' => ['error' => 'Not found product by id ' . $id]], Response::HTTP_NOT_FOUND);
        }

        $requestData = json_decode($request->getContent(), true);

        if (isset($requestData['name'])) {
            $product['name'] = $requestData['name'];
        }

        if (isset($requestData['description'])) {
            $product['description'] = $requestData['description'];
        }

        if (isset($requestData['price'])) {
            $product['price'] = $requestData['price'];
        }

        // TODO update in db

        return new JsonResponse(['data' => $product], Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/api/products/{id}', name: 'delete_product', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deleteProduct(string $id): JsonResponse
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return new JsonResponse(['data' => ['error' => 'Not found product by id ' . $id]], Response::HTTP_NOT_FOUND);
        }

        // TODO delete from db

        return new JsonResponse([], Response::HTTP_NO_CONTENT);
    }

    /**
     * @param array $products
     * @param string $id
     * @return array|null
     */
    private function getProductItemById(array $products, string $id): ?array
    {
        foreach ($products as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }

}
