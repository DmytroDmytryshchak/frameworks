<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api_')]
final class TestController extends AbstractController
{
    public const TRANSACTIONS = [
        [
            'id' => 1,
            'title' => 'Salary',
            'amount' => 1500,
            'category' => 'Income'
        ],
        [
            'id' => 2,
            'title' => 'Groceries',
            'amount' => -100,
            'category' => 'Food'
        ],
        [
            'id' => 3,
            'title' => 'Coffee',
            'amount' => -5,
            'category' => 'Food'
        ],
        [
            'id' => 4,
            'title' => 'Taxi',
            'amount' => -15,
            'category' => 'Transport'
        ]
    ];

    /**
     * GET /api/transactions
     *
     * @return JsonResponse Returns an array of all transactions
     * @status 200 OK
     */
    #[Route('/transactions', name: 'transactions_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json([
            'status' => 'success',
            'data' => self::TRANSACTIONS
        ], Response::HTTP_OK);
    }

    /**
     * POST /api/transactions
     *
     * @param Request $request JSON body:
     * {
     *   "title": "string",
     *   "amount": 100,
     *   "category": "string"
     * }
     *
     * @status 201 Created
     * @status 400 Bad Request
     * @status 500 Internal Server Error
     */
    #[Route('/transactions', name: 'transactions_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        try {

            $data = json_decode($request->getContent(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return $this->json([
                    'error' => 'Invalid JSON format'
                ], Response::HTTP_BAD_REQUEST);
            }

            if (
                empty($data['title']) ||
                !isset($data['amount']) ||
                empty($data['category'])
            ) {
                return $this->json([
                    'error' => 'Validation failed',
                    'details' => 'Fields "title", "amount" and "category" are required'
                ], Response::HTTP_BAD_REQUEST);
            }

            $newTransaction = [
                'id' => count(self::TRANSACTIONS) + 1,
                'title' => $data['title'],
                'amount' => $data['amount'],
                'category' => $data['category']
            ];

            return $this->json(
                $newTransaction,
                Response::HTTP_CREATED
            );

        } catch (\Exception $e) {

            return $this->json([
                'error' => 'Server error'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/transactions/{id}
     *
     * @param int $id
     *
     * @status 200 OK
     * @status 404 Not Found
     */
    #[Route('/transactions/{id}', name: 'transactions_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $transaction = $this->findTransactionById($id);

        if (!$transaction) {

            return $this->json([
                'error' => 'Resource not found',
                'message' => "Transaction with ID $id does not exist"
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json(
            $transaction,
            Response::HTTP_OK
        );
    }

    /**
     * PATCH /api/transactions/{id}
     *
     * @param int $id
     * @param Request $request
     *
     * @status 200 OK
     * @status 400 Bad Request
     * @status 404 Not Found
     */
    #[Route('/transactions/{id}', name: 'transactions_update', methods: ['PATCH'])]
    public function update(
        int $id,
        Request $request
    ): JsonResponse
    {
        $transaction = $this->findTransactionById($id);

        if (!$transaction) {

            return $this->json([
                'error' => 'Transaction not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode(
            $request->getContent(),
            true
        );

        if (!$data) {

            return $this->json([
                'error' => 'No data provided'
            ], Response::HTTP_BAD_REQUEST);
        }

        return $this->json([
            'message' => "Transaction $id updated successfully",
            'data' => array_merge(
                $transaction,
                $data
            )
        ], Response::HTTP_OK);
    }

    /**
     * DELETE /api/transactions/{id}
     *
     * @param int $id
     *
     * @status 200 OK
     * @status 404 Not Found
     */
    #[Route('/transactions/{id}', name: 'transactions_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $transaction = $this->findTransactionById($id);

        if (!$transaction) {

            return $this->json([
                'error' => 'Transaction not found'
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'message' => "Transaction $id has been deleted"
        ], Response::HTTP_OK);
    }

    private function findTransactionById(int $id): ?array
    {
        foreach (self::TRANSACTIONS as $transaction) {

            if ($transaction['id'] === $id) {
                return $transaction;
            }
        }

        return null;
    }
}