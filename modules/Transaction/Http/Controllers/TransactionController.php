<?php

namespace Modules\Transaction\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use Modules\Transaction\Http\Resources\TransactionsResource;
use Modules\Transaction\Models\Transaction;

class TransactionController extends BaseController
{
    private function rules(): array
    {
        return [
            'transactions.*.transaction_hash' => 'required|string',
            'transactions.*.type' => [
                'required',
                'string',
                Rule::in(['simpleBuy', 'newSlot', 'upgrade', 'registration']),
            ],
            'transactions.*.from' => 'required|string|exists:users,account',
            'transactions.*.to' => 'string|exists:users,account',
            'transactions.*.price' => 'numeric',
            'transactions.*.lvl' => 'numeric|min:1|max:12',
        ];
    }

    public function index(): AnonymousResourceCollection
    {
        $transactions = Transaction::all();

        return TransactionsResource::collection($transactions);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/transactions/get",
     *     operationId="getTransaction",
     *     tags={"Transaction"},
     *     summary="Get transactions",
     *     description="Retrieve transactions for a specific account",
     *
     *     @OA\Parameter(
     *         name="account",
     *         in="query",
     *         description="Account identifier",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *             type="array",
     *
     *             @OA\Items(ref="#/components/schemas/TransactionResource")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Validation error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(
     *                 property="error",
     *                 type="object",
     *                 description="Validation error details",
     *
     *                 @OA\AdditionalProperties(
     *                     type="string",
     *                     example="The account field is required."
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getTransaction(Request $request): Response
    {
        $validator = Validator::make($request->all(),
            ['account' => 'required']
        );

        if ($validator->fails()) {
            return response(['error' => $validator->errors()], 400);
        }

        $transactionsFrom = Transaction::where('from', $request->account)->get();
        $transactionsTo = Transaction::where('to', $request->account)->get();
        $merged = $transactionsFrom->merge($transactionsTo)->sortByDesc('created_at');

        return response(['data' => TransactionsResource::collection($merged)], 200);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/transactions/send-transaction",
     *     operationId="saveTransaction",
     *     tags={"Transaction"},
     *     summary="Save transactions",
     *     description="Save multiple transactions",
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             type="object",
     *             required={"transactions"},
     *
     *             @OA\Property(
     *                 property="transactions",
     *                 type="array",
     *
     *                 @OA\Items(ref="#/components/schemas/TransactionInput")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="success",
     *                     type="boolean",
     *                     description="Flag indicating the success of the transaction saving"
     *                 ),
     *                 @OA\Property(
     *                     property="message",
     *                     type="string",
     *                     description="Success message"
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(
     *                 property="errors",
     *                 type="array",
     *
     *                 @OA\Items(
     *                     type="string",
     *                     description="Error message"
     *                 )
     *             )
     *         )
     *     )
     * )
     *
     * @OA\Schema(
     *     schema="TransactionInput",
     *     type="object",
     *     title="Transaction Input",
     *     required={"from", "to", "type", "transaction_hash", "price", "lvl"},
     *
     *     @OA\Property(
     *         property="from",
     *         type="string",
     *         description="Account of the sender"
     *     ),
     *     @OA\Property(
     *         property="to",
     *         type="string",
     *         description="Account of the recipient"
     *     ),
     *     @OA\Property(
     *         property="type",
     *         type="string",
     *         description="Type of transaction"
     *     ),
     *     @OA\Property(
     *         property="transaction_hash",
     *         type="string",
     *         description="Transaction hash"
     *     ),
     *     @OA\Property(
     *         property="price",
     *         type="integer",
     *         description="Price of the transaction"
     *     ),
     *     @OA\Property(
     *         property="lvl",
     *         type="integer",
     *         description="Level of the transaction"
     *     )
     * )
     */
    public function saveTransaction(Request $request): Response
    {
        $validator = Validator::make($request->all(), $this->rules());

        try {
            if (array_key_exists('transactions', $request->all()) === false) {
                throw new InvalidArgumentException('Incorrect input data format');
            }

            $transactions = $validator->validated()['transactions'];

            $invalidTransactions = [];
            foreach ($validator->getMessageBag()->keys() as $key) {
                $key = (int) filter_var($key, FILTER_SANITIZE_NUMBER_INT);
                $invalidTransactions[] = $transactions[$key];
                unset($transactions[$key]);
            }

            foreach ($transactions as $transaction) {
                Transaction::create($transaction);
            }

            if (count($invalidTransactions) > 0) {
                return response([
                    'data' => [
                        'success' => true,
                        'invalid_transactions' => $invalidTransactions,
                        'errors' => $validator->errors(),
                        'message' => 'Transactions was saved, but has errors',
                    ],
                ]);
            }
        } catch (Exception $exception) {
            return response(['errors' => [$exception->getMessage()]], 400);
        }

        return response([
            'data' => [
                'success' => true,
                'message' => 'Transactions was saved',
            ],
        ], 200);
    }
}
