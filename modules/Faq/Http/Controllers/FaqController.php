<?php

declare(strict_types=1);

namespace Modules\Faq\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Faq\Http\Resources\FaqSectionResource;
use Modules\Faq\Services\FaqService;
use OpenApi\Attributes as OA;

class FaqController extends Controller
{
    public function __construct(
        private readonly FaqService $service
    ) {
    }

    /**
     * Get FAQ list
     *
     * @OA\Get(
     *     path="/api/v1/faq",
     *     tags={"FAQ"},
     *     summary="Get list of FAQ sections with items",
     *     description="Returns all FAQ sections with their items and translations",
     *     operationId="getFaqList",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *              type="object",
     *
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *
     *                  @OA\Items(
     *                      type="object",
     *
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="section", type="string", example="General Questions"),
     *                      @OA\Property(
     *                          property="translations",
     *                          type="object",
     *                          @OA\Property(
     *                              property="ru",
     *                              type="object",
     *                              @OA\Property(property="section", type="string", example="Общие вопросы")
     *                          )
     *                      ),
     *                      @OA\Property(
     *                          property="items",
     *                          type="array",
     *
     *                          @OA\Items(
     *                              type="object",
     *
     *                              @OA\Property(property="id", type="integer", example=34),
     *                              @OA\Property(
     *                                  property="translations",
     *                                  type="object",
     *                                  @OA\Property(
     *                                      property="en",
     *                                      type="object",
     *                                      @OA\Property(property="question", type="string", example="What is this service?"),
     *                                      @OA\Property(property="answer", type="string", example="This is a FAQ service")
     *                                  ),
     *                                  @OA\Property(
     *                                      property="ru",
     *                                      type="object",
     *                                      @OA\Property(property="question", type="string", example="Что это за сервис?"),
     *                                      @OA\Property(property="answer", type="string", example="Это сервис FAQ")
     *                                  )
     *                              )
     *                          )
     *                      )
     *                  )
     *              )
     *          )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="message", type="string", example="Internal server error")
     *         )
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        $sections = $this->service->getAllSections();

        return FaqSectionResource::collection($sections)->response();
    }
}
