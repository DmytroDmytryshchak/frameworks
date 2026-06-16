<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestController extends Controller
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
     */
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => self::TRANSACTIONS
        ], Response::HTTP_OK);
    }

    /**
     * POST /api/transactions
     */
    public function create(Request $request)
    {
        try {

            $data = json_decode($request->getContent(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json([
                    'error' => 'Invalid JSON format'
                ], Response::HTTP_BAD_REQUEST);
            }

            if (
                empty($data['title']) ||
                !isset($data['amount']) ||
                empty($data['category'])
            ) {
                return response()->json([
                    'error' => 'Validation failed',
                    'details' => 'title, amount, category are required'
                ], Response::HTTP_BAD_REQUEST);
            }

            $newTransaction = [
                'id' => count(self::TRANSACTIONS) + 1,
                'title' => $data['title'],
                'amount' => $data['amount'],
                'category' => $data['category']
            ];

            return response()->json(
                $newTransaction,
                Response::HTTP_CREATED
            );

        } catch (\Exception $e) {

            return response()->json([
                'error' => 'Server error'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/transactions/{id}
     */
    public function show($id)
    {
        $transaction = $this->findTransactionById($id);

        if (!$transaction) {
            return response()->json([
                'error' => 'Not found',
                'message' => "Transaction with ID {$id} not found"
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json(
            $transaction,
            Response::HTTP_OK
        );
    }

    /**
     * PATCH /api/transactions/{id}
     */
    public function update(Request $request, $id)
    {
        $transaction = $this->findTransactionById($id);

        if (!$transaction) {
            return response()->json([
                'error' => 'Transaction not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return response()->json([
                'error' => 'No data provided'
            ], Response::HTTP_BAD_REQUEST);
        }

        return response()->json([
            'message' => "Transaction {$id} updated successfully",
            'data' => array_merge($transaction, $data)
        ], Response::HTTP_OK);
    }

    /**
     * DELETE /api/transactions/{id}
     */
    public function delete($id)
    {
        $transaction = $this->findTransactionById($id);

        if (!$transaction) {
            return response()->json([
                'error' => 'Transaction not found'
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'message' => "Transaction {$id} deleted"
        ], Response::HTTP_OK);
    }

    private function findTransactionById($id)
    {
        foreach (self::TRANSACTIONS as $transaction) {
            if ($transaction['id'] == $id) {
                return $transaction;
            }
        }

        return null;
    }
}
